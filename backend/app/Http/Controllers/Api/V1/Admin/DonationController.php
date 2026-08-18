<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\DonationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\DonationStatusRequest;
use App\Http\Resources\V1\DonationResource;
use App\Models\Donation;
use App\Services\CsvExporter;
use App\Services\DonationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationController extends Controller
{
    public function __construct(
        private readonly DonationService $donations,
        private readonly CsvExporter $csv,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Donation::class);

        $donations = Donation::query()
            ->with(['impactProgram', 'donor'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('method'), fn ($q) => $q->where('payment_method', $request->string('method')))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('transaction_reference', 'like', "%{$request->string('search')}%")
                    ->orWhere('donor_email', 'like', "%{$request->string('search')}%")
                    ->orWhere('donor_first_name', 'like', "%{$request->string('search')}%")
                    ->orWhere('donor_last_name', 'like', "%{$request->string('search')}%");
            }))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return DonationResource::collection($donations)->response();
    }

    public function show(Donation $donation): JsonResponse
    {
        $this->authorize('view', $donation);

        return (new DonationResource($donation->load(['impactProgram', 'donor', 'receipts'])))->response();
    }

    public function updateStatus(DonationStatusRequest $request, Donation $donation): JsonResponse
    {
        $status = DonationStatus::from($request->string('status'));

        $donation = match ($status) {
            DonationStatus::Completed => $donation->payment_gateway === 'manual'
                ? $this->donations->complete($donation)
                : $this->donations->verifyAndSettle($donation),
            DonationStatus::Refunded => $this->donations->markRefunded($donation),
            DonationStatus::Void => $this->donations->markFailed($donation),
            default => $this->donations->verifyAndSettle($donation),
        };

        return (new DonationResource($donation))->response();
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Donation::class);
        abort_unless($request->user()->can('donations.export'), 403);

        $donations = Donation::query()
            ->with('impactProgram')
            ->latest()
            ->get();

        return $this->csv->download('donations', $donations, [
            'Reference' => 'transaction_reference',
            'Date' => 'created_at',
            'Donor' => 'donor_first_name',
            'Donor Email' => 'donor_email',
            'Amount' => 'amount',
            'Currency' => 'currency',
            'Method' => 'payment_method',
            'Gateway' => 'payment_gateway',
            'Status' => 'status',
            'Program' => 'impactProgram.title',
            'Receipt' => 'receipt_no',
        ]);
    }
}
