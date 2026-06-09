@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">Edit Customer: {{ $customer->name }}</h2>
                
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Customer Name *</label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                               class="w-full px-3 py-2 border rounded-md">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Customer Type *</label>
                        <select name="type" required class="w-full px-3 py-2 border rounded-md">
                            <option value="individual" {{ old('type', $customer->type) == 'individual' ? 'selected' : '' }}>Individual</option>
                            <option value="office" {{ old('type', $customer->type) == 'office' ? 'selected' : '' }}>Office/Group</option>
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Contact Number</label>
                            <input type="text" name="contact_number" value="{{ old('contact_number', $customer->contact_number) }}"
                                   class="w-full px-3 py-2 border rounded-md">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                                   class="w-full px-3 py-2 border rounded-md">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Address</label>
                        <textarea name="address" rows="2" class="w-full px-3 py-2 border rounded-md">{{ old('address', $customer->address) }}</textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Credit Limit *</label>
                            <input type="number" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}" step="0.01" required
                                   class="w-full px-3 py-2 border rounded-md">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Payday Schedule *</label>
                            <select name="payday_schedule" id="payday_schedule" required class="w-full px-3 py-2 border rounded-md">
                                <option value="twice_monthly" {{ old('payday_schedule', $customer->payday_schedule) == 'twice_monthly' ? 'selected' : '' }}>Twice Monthly (15th & 30th)</option>
                                <option value="weekly" {{ old('payday_schedule', $customer->payday_schedule) == 'weekly' ? 'selected' : '' }}>Weekly (Every Friday)</option>
                                <option value="custom" {{ old('payday_schedule', $customer->payday_schedule) == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-4" id="custom_payday_div" style="display: {{ old('payday_schedule', $customer->payday_schedule) == 'custom' ? 'block' : 'none' }}">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Custom Payday (Day of Month) *</label>
                        <input type="number" name="custom_payday" value="{{ old('custom_payday', $customer->custom_payday) }}" min="1" max="31"
                               class="w-full px-3 py-2 border rounded-md">
                    </div>
                    
                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active) ? 'checked' : '' }} class="mr-2">
                            <span class="text-gray-700">Customer is active</span>
                        </label>
                    </div>
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Update Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('payday_schedule').addEventListener('change', function() {
        document.getElementById('custom_payday_div').style.display = this.value === 'custom' ? 'block' : 'none';
    });
</script>
@endsection