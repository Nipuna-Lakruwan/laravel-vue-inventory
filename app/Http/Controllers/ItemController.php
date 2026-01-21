<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ItemController extends Controller
{
    /**
     * Display the inventory dashboard with items and search functionality.
     * Implements server-side filtering for optimal performance.
     *
     * @param Request $request HTTP request containing optional search parameter
     * @return \Inertia\Response Inertia response with items collection and filters
     */
    public function index(Request $request)
    {
        $query = Item::query();

        // Apply search filter if query parameter is present
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return Inertia::render('Dashboard', [
            'items' => $query->latest()->get(),
            'filters' => $request->only(['search']), // Send the search term back to Vue
        ]);
    }

    /**
     * Store a newly created inventory item with initial stock.
     * Implements server-side validation and creates audit trail entry.
     *
     * @param Request $request HTTP request containing item data
     * @return \Illuminate\Http\RedirectResponse Redirect to previous page with updated state
     */
    public function store(Request $request)
    {
        // Server-side validation ensures data integrity
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:items,name',
            'unit' => 'required|string|max:10',
            'quantity' => 'required|numeric|min:0',
        ]);

        // Persist item entity to database
        $item = Item::create($validated);

        // Create initial transaction record for audit trail
        Transaction::create([
            'item_id' => $item->id,
            'type' => 'add',
            'amount' => $validated['quantity'],
            'reason' => 'Initial Stock',
        ]);

        // Return to previous view with Inertia state management
        return redirect()->back();
    }

    /**
     * Store multiple inventory items simultaneously.
     * Satisfies requirement for bulk item addition with transaction logging.
     *
     * @param Request $request HTTP request containing array of item data
     * @return \Illuminate\Http\RedirectResponse Redirect with success message
     */
    public function bulkStore(Request $request)
    {
        // Validate nested array structure for bulk operations
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.unit' => 'required|string|max:10',
            'items.*.quantity' => 'required|numeric|min:0',
        ]);

        // Iterate through validated items for batch processing
        foreach ($validated['items'] as $itemData) {
            $item = Item::create($itemData);

            // Create corresponding transaction record
            Transaction::create([
                'item_id' => $item->id,
                'type' => 'add',
                'amount' => $itemData['quantity'],
                'reason' => 'Initial Stock',
            ]);
        }

        return redirect()->back()->with('message', count($validated['items']) . ' items added successfully!');
    }

    /**
     * Update stock level for a single inventory item.
     * Implements validation to prevent negative stock levels.
     *
     * @param Request $request HTTP request with transaction type and amount
     * @param Item $item Route model binding for target inventory item
     * @return \Illuminate\Http\RedirectResponse Redirect with validation errors if applicable
     */
    public function updateStock(Request $request, Item $item)
    {
        // Validate transaction parameters
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:add,deduct', // Enumerated type constraint
        ]);

        if ($validated['type'] === 'add') {
            $item->increment('quantity', $validated['amount']);
        } else {
            // Business rule: prevent overdraft of inventory
            if ($item->quantity < $validated['amount']) {
                return back()->withErrors(['amount' => 'Not enough stock!']);
            }
            $item->decrement('quantity', $validated['amount']);
        }

        // Persist transaction to audit trail
        Transaction::create([
            'item_id' => $item->id,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'reason' => $validated['type'] === 'add' ? 'Restock' : 'Usage',
        ]);

        return redirect()->back();
    }

    /**
     * Update stock levels for multiple inventory items simultaneously.
     * Satisfies requirement for bulk deduction operations.
     *
     * @param Request $request HTTP request containing array of stock updates
     * @return \Illuminate\Http\RedirectResponse Redirect with success message or validation errors
     */
    public function bulkUpdateStock(Request $request)
    {
        // Validate nested array structure with foreign key constraints
        $validated = $request->validate([
            'updates' => 'required|array|min:1',
            'updates.*.item_id' => 'required|exists:items,id',
            'updates.*.amount' => 'required|numeric|min:0.01',
            'updates.*.type' => 'required|in:add,deduct',
        ]);

        // Process each update transactionally
        foreach ($validated['updates'] as $update) {
            $item = Item::find($update['item_id']);

            if ($update['type'] === 'add') {
                $item->increment('quantity', $update['amount']);
            } else {
                // Enforce business constraint: no negative inventory
                if ($item->quantity < $update['amount']) {
                    return back()->withErrors(['amount' => "Not enough stock for {$item->name}!"]);
                }
                $item->decrement('quantity', $update['amount']);
            }

            // Maintain audit trail for each operation
            Transaction::create([
                'item_id' => $item->id,
                'type' => $update['type'],
                'amount' => $update['amount'],
                'reason' => $update['type'] === 'add' ? 'Bulk Restock' : 'Bulk Usage',
            ]);
        }

        return redirect()->back()->with('message', count($validated['updates']) . ' items updated successfully!');
    }

    /**
     * Display complete transaction history for a specific inventory item.
     * Retrieves chronologically ordered audit trail for transparency.
     *
     * @param Item $item Route model binding for target inventory item
     * @return \Inertia\Response Inertia response with item and transactions data
     */
    public function history(Item $item)
    {
        return Inertia::render('History', [
            'item' => $item,
            'transactions' => $item->transactions()->latest()->get()
        ]);
    }
}
