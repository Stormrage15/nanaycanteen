@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Customer Management</h2>
                    <a href="{{ route('customers.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + Add New Customer
                    </a>
                </div>
                
                <!-- Search and Filter -->
                <form method="GET" class="mb-6 flex gap-4 items-end">
    <div class="w-80">
        <input type="text" name="search" placeholder="Search by name, contact, or email..." 
               value="{{ request('search') }}" class="w-full px-3 py-2 border rounded-md">
    </div>
    <div>
        <select name="type" class="px-3 py-2 border rounded-md">
            <option value="">Types</option>
            <option value="individual" {{ request('type') == 'individual' ? 'selected' : '' }}>Individual</option>
            <option value="office" {{ request('type') == 'office' ? 'selected' : '' }}>Office/Group</option>
        </select>
    </div>
    <div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Filter</button>
        <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
    </div>
</form>
                
                <!-- Customers Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-6 py-3 text-left">Name</th>
                                <th class="px-6 py-3 text-left">Type</th>
                                <th class="px-6 py-3 text-left">Contact</th>
                                <th class="px-6 py-3 text-right">Credit Limit</th>
                                <th class="px-6 py-3 text-right">Outstanding</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $customer->name }}</td>
                                <td class="px-6 py-4 capitalize">{{ $customer->type }}</td>
                                <td class="px-6 py-4">{{ $customer->contact_number ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-right">₱{{ number_format($customer->credit_limit, 2) }}</td>
                                <td class="px-6 py-4 text-right text-red-600">₱{{ number_format($customer->outstanding_balance, 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($customer->is_active)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Active</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-green-600 hover:text-green-900 mr-2">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this customer?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No customers found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection