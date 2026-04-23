@extends('admin.layout')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center mb-6">
                <a href="{{ route('data-packages.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <h2 class="text-xl font-bold text-gray-800">Create New Data Package</h2>
            </div>

            <form action="{{ route('data-packages.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <!-- Network -->
                    <div>
                        <label for="network" class="block text-sm font-medium text-gray-700 mb-2">
                            Network <span class="text-red-500">*</span>
                        </label>
                        <select id="network" name="network" required
                                class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            <option value="">Select Network</option>
                            @foreach($networks as $value => $label)
                                <option value="{{ $value }}" {{ old('network') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('network')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
    
                    <!-- Package Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        

                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700 mb-2">
                                Size (Displays to users) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="size" name="size" value="{{ old('size') }}" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="e.g., 10 GB">
                            @error('size')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Price & Delivery -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Your Price (₵) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" 
                                   step="0.01" min="0" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="e.g., 42.00">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    <!-- Price & Delivery -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700 mb-2">
                                Volume (Hubnet) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="volume" name="volume" value="{{ old('volume') }}" 
                                   step="0.01" min="0" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                   placeholder="e.g., 2000">
                            @error('volume')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description (Optional)
                        </label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                  placeholder="Add package description...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="ml-2 text-sm text-gray-700">Active (Visible to users)</span>
                        </label>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-6 border-t">
                        <a href="{{ route('data-packages.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                            Create Package
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection