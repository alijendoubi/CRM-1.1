<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;

/**
 * Lead Controller
 * 
 * Manages lead creation, updates, assignment, and conversion.
 */
class LeadController extends Controller
{
    /**
     * Display a listing of leads with filtering and sorting
     */
    public function index(Request $request): JsonResponse
    {
        $leads = QueryBuilder::for(Lead::class)
            ->allowedFilters([
                'status',
                'source',
                AllowedFilter::exact('assigned_to'),
                AllowedFilter::scope('assigned_to'),
            ])
            ->allowedSorts(['created_at', 'last_contact_at', 'estimated_value'])
            ->allowedIncludes(['assignedUser', 'activities', 'documents'])
            ->paginate($request->get('per_page', 15));

        return response()->json($leads);
    }

    /**
     * Store a newly created lead
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'source' => 'required|in:' . implode(',', Lead::getSources()),
            'interest_type' => 'nullable|string',
            'estimated_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $lead = Lead::create($validated);

        // Log activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => Activity::TYPE_CREATED,
            'description' => 'Lead created',
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
        ]);

        return response()->json($lead->load('assignedUser'), 201);
    }

    /**
     * Display the specified lead
     */
    public function show(Lead $lead): JsonResponse
    {
        $lead->load(['assignedUser', 'activities.user', 'documents', 'project']);
        return response()->json($lead);
    }

    /**
     * Update the specified lead
     */
    public function update(Request $request, Lead $lead): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'sometimes|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'source' => 'sometimes|in:' . implode(',', Lead::getSources()),
            'status' => 'sometimes|in:' . implode(',', Lead::getStatuses()),
            'interest_type' => 'nullable|string',
            'estimated_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'last_contact_at' => 'nullable|date',
        ]);

        $oldStatus = $lead->status;
        $lead->update($validated);

        // Log status change
        if (isset($validated['status']) && $oldStatus !== $validated['status']) {
            Activity::create([
                'user_id' => auth()->id(),
                'type' => Activity::TYPE_STATUS_CHANGED,
                'description' => "Status changed from {$oldStatus} to {$validated['status']}",
                'subject_type' => Lead::class,
                'subject_id' => $lead->id,
                'properties' => ['old_status' => $oldStatus, 'new_status' => $validated['status']],
            ]);
        }

        return response()->json($lead->load('assignedUser'));
    }

    /**
     * Remove the specified lead
     */
    public function destroy(Lead $lead): JsonResponse
    {
        Activity::create([
            'user_id' => auth()->id(),
            'type' => Activity::TYPE_DELETED,
            'description' => 'Lead deleted',
            'subject_type' => Lead::class,
            'subject_id' => $lead->id,
        ]);

        $lead->delete();

        return response()->json(['message' => 'Lead deleted successfully']);
    }

    /**
     * Get lead statistics
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total' => Lead::count(),
            'by_status' => Lead::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'by_source' => Lead::selectRaw('source, COUNT(*) as count')
                ->groupBy('source')
                ->pluck('count', 'source'),
            'total_value' => Lead::sum('estimated_value'),
            'recent' => Lead::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return response()->json($stats);
    }
}
