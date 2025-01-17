<?php

namespace App\Repositories;

use App\DTOs\DonationData;
use App\Events\RefreshDonationsEvent;
use App\Http\Requests\DonationRequest;
use App\Http\Requests\UpdateDonationStatusRequest;
use App\Jobs\CreateDonationJob;
use App\Models\Donation;

class DonationRepository
{
    const PAGINATION_COUNT = 10;

    public function __construct(protected Donation $model)
    {}

    public function create(DonationRequest $request)
    {
        CreateDonationJob::dispatch(DonationData::fromRequest($request));

        $isNewDonation = true;
        event(new RefreshDonationsEvent($isNewDonation));
    }

    public function getDonation(string $id)
    {
        $donation = $this->model->find($id);
        if (!$donation) {
            return response()->json(['error' => 'Bağış bulunamadı'], 404);
        }

        if ($donation->status =! "idle") {
            return response()->json(['error' => 'İşlem yapılamaz'], 500);
        }

        $donation->status = 'donor_contacted';
        $donation->save();

        event(new RefreshDonationsEvent());

        return $donation;
    }

    public function updateDonationStatus(UpdateDonationStatusRequest $request, $id)
    {
        $status = $request->input('status');

        $donation = $this->model->find($id);
        if (!$donation) {
            return response()->json(['error' => 'Bağış bulunamadı'], 404);
        }

        if ($donation->status =! "donor_contacted") {
            return response()->json(['error' => 'İşlem yapılamaz'], 500);
        }

        $donation->status = $status;
        $donation->save();

        event(new RefreshDonationsEvent());

        return response()->json(['message' => 'Durum güncellendi']);
    }

    public function filterByDonorId($query, int $donorId)
    {
        if (!empty($donorId)) {
            $query->where(function ($q) use ($donorId) {
                $q->whereHas('donor', function ($subQuery) use ($donorId) {
                    $subQuery->where('id', $donorId);
                });
            });
        }

        return $query;
    }

    public function filterByPhoneOrName($query, $searchText)
    {
        if (!empty($searchText)) {
            if (!empty($searchText)) {
                $query->where('name', 'like', '%' . $searchText . '%');
            }
        }

        return $query;
    }

    public function filterByStatus($query, $status)
    {
        $validStatuses = ['idle', 'donor_contacted', 'donation_received'];

        $query->when(!empty($status) && in_array($status, $validStatuses), function ($q) use ($status) {
            $q->where('status', $status);
        });

        return $query;
    }


    public function getFilteredResults(int $donorId, array $filters = [])
    {
        $query = $this->model->query();

        $query = $this->filterByDonorId($query, $donorId ?? null);
        $query = $this->filterByPhoneOrName($query, $filters['search'] ?? null);
        $query = $this->filterByStatus($query, $filters['status'] ?? null);

        return $query->with(['donationType', 'donor'])
        ->orderBy('created_at', 'desc')
        ->paginate(self::PAGINATION_COUNT);
    }
}
