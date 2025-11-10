<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Order;

class ContactsController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $customers = Customer::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10, ['*'], 'customers_page')
            ->withQueryString();

        $suppliers = Supplier::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10, ['*'], 'suppliers_page')
            ->withQueryString();

        return view('admin.contacts.index', [
            'q' => $q,
            'customers' => $customers,
            'suppliers' => $suppliers,
        ]);
    }

    // Customers
    public function storeCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'customer_category_id' => ['nullable', 'integer'],
        ]);

        $c = new Customer();
        $c->name = $data['name'];
        $c->email = $data['email'] ?? null;
        $c->phone = $data['phone'] ?? null;
        $c->customer_category_id = $data['customer_category_id'] ?? null;
        $c->save();

        return back()->with('status', 'Customer created.');
    }

    public function updateCustomer(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'customer_category_id' => ['nullable', 'integer'],
        ]);

        $customer->name = $data['name'];
        $customer->email = $data['email'] ?? null;
        $customer->phone = $data['phone'] ?? null;
        $customer->customer_category_id = $data['customer_category_id'] ?? null;
        $customer->save();

        return back()->with('status', 'Customer updated.');
    }

    public function destroyCustomer(Customer $customer)
    {
        // Prevent delete if customer is referenced by orders
        if (Order::where('customer_id', $customer->id)->exists()) {
            return back()->with('error', 'Cannot delete customer because there are orders linked to this customer.');
        }
        $customer->delete();
        return back()->with('status', 'Customer deleted.');
    }

    // Suppliers
    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $s = new Supplier();
        $s->name = $data['name'];
        $s->email = $data['email'] ?? null;
        $s->phone = $data['phone'] ?? null;
        $s->address = $data['address'] ?? null;
        $s->save();

        return back()->with('status', 'Supplier created.');
    }

    public function updateSupplier(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $supplier->name = $data['name'];
        $supplier->email = $data['email'] ?? null;
        $supplier->phone = $data['phone'] ?? null;
        $supplier->address = $data['address'] ?? null;
        $supplier->save();

        return back()->with('status', 'Supplier updated.');
    }

    public function destroySupplier(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('status', 'Supplier deleted.');
    }
}
