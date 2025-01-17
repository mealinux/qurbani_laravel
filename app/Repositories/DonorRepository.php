<?php

namespace App\Repositories;

use App\Models\Donor;

class DonorRepository
{
    const PAGINATION_COUNT = 10;

    public function __construct(protected Donor $model)
    {}

    public function create(string $phone): Donor
    {
        return $this->model->firstOrCreate(['phone' => $phone]);
    }

    public function getDonor(string $id)
    {
        $donor = $this->model->find($id);
        if (!$donor) {
            return response()->json(['error' => 'Bağışçı bulunamadı'], 404);
        }

        return $donor;
    }


    public function filterByPhoneOrName($query, $searchText)
    {
        if (!empty($searchText)) {
            $query->where('phone', 'like', '%' . $searchText . '%');
        }

        return $query;
    }

    public function filterByStatus($query, $status)
    {
        $validStatuses = ['idle', 'donor_contacted', 'donation_received'];

        $query->when(!empty($status) && in_array($status, $validStatuses), function ($q) use ($status) {
            $q->whereHas('donations', function ($query) use ($status) {
                $query->where('status', $status);
            });
        });

        return $query;
    }


    public function getFilteredResults(array $filters = [])
    {
        $query = $this->model->query();

        $query = $this->filterByPhoneOrName($query, $filters['search'] ?? null);
        $query = $this->filterByStatus($query, $filters['status'] ?? null);

        return $query->without(['donations'])
            ->orderBy('created_at', 'desc')
            ->paginate(self::PAGINATION_COUNT);
    }
}
