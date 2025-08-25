<?php

namespace Modules\SubscriptionPlan\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Modules\SubscriptionPlan\Entities\SubscriptionPlan;
use Illuminate\Support\Str;
use Modules\SubscriptionPlan\DataTable\SubscriptionPlanDataTable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SubscriptionPlanController extends Controller
{
    /**s
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(SubscriptionPlanDataTable $dataTable)
    {
        return $dataTable->render('subscriptionplan::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('subscriptionplan::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                 => 'required|string|max:255',
            'description'            => 'required',
            'price'                 => 'required|numeric|min:0',
            'duration'              => 'required|in:weekly,monthly,yearly',
            'digest_frequency'      => 'required|in:daily,weekly,monthly',
            // 'max_news_per_digest'   => 'nullable|integer|min:1',
            // 'allow_social_sharing'  => 'required|boolean',
            'auto_renewal'          => 'required|boolean',
        ]);
        $price = $request->plan_type === 'free' ? 0.00 : $request->price;

        // Store the data
        $plan = new SubscriptionPlan();
        $plan->title = $validated['title'];
        $plan->price = $price;
        $plan->plan_type = $validated['plan_type'];
        $plan->duration_days = $validated['duration'];
        $plan->description = $validated['description'];
        // $plan->frequency  = $validated['digest_frequency'];
        $plan->number_of_news  = $validated['max_news_per_digest'] ?? 0;
        // $plan->social_sharing = $validated['allow_social_sharing'];
        // $plan->auto_renewal         = $validated['auto_renewal'];
        $plan->status               = 1; // default status (you can also take from hidden input or form select)

        $plan->save();

        return redirect()->route('subscriptionplan.index')->with('success', localize('Subscription Plan created successfully.'));
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('subscriptionplan::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        return view('subscriptionplan::edit', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {


        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            // 'duration' => 'required|in:weekly,monthly,yearly',
            'digest_frequency' => 'nullable|in:daily,weekly,monthly',
            'max_news_per_digest' => 'nullable|integer|min:0',
            // 'allow_social_sharing' => 'required|boolean',
            // 'auto_renewal' => 'required|boolean',
        ]);

        $plan = SubscriptionPlan::findOrFail($id);
        $price = $request->plan_type === 'free' ? 0.00 : $request->price;


        $plan->update([
            'title' => $request->title,
            'price' => $price,
            'plan_type' => $request->plan_type,
            'duration_days' => $request->duration,
            'description' => $request->description,
            'frequency' => $request->digest_frequency,
            'number_of_news' => $request->max_news_per_digest,
            // 'social_sharing' => $request->allow_social_sharing,
            // 'auto_renewal' => $request->auto_renewal,
        ]);

        return redirect()->route('subscriptionplan.index')->with('success', localize('Subscription plan updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        $plan->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Plan deleted successfully.'
        ]);
    }
}
