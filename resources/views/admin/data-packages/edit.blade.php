@extends('admin.layout')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center mb-6">
                <a href="{{ route('data-packages.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <h2 class="text-xl font-bold text-gray-800">Edit Data Package</h2>
            </div>

            <form action="{{ route('data-packages.update', $dataPackage) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Network -->
                    <div>
                        <label for="network" class="block text-sm font-medium text-gray-700 mb-2">
                            Network <span class="text-red-500">*</span>
                        </label>
                        <select id="network" name="network" required
                                class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            <option value="">Select Network</option>
                            @foreach($networks as $key => $name)
                                <option value="{{ $key }}" {{ $dataPackage->network == $key ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('network')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Package Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Package Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $dataPackage->name) }}" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>-->

                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700 mb-2">
                                Size <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="size" name="size" value="{{ old('size', $dataPackage->size) }}" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            @error('size')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Price & Delivery -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Price (₵) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="price" name="price" 
                                   value="{{ old('price', $dataPackage->price) }}" 
                                   step="0.01" min="0" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="delivery_time" class="block text-sm font-medium text-gray-700 mb-2">
                                Volume <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="delivery_time" name="volume" 
                                   value="{{ old('delivery_time', $dataPackage->volume) }}" required
                                   class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            @error('delivery_time')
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
                                  class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ old('description', $dataPackage->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                            Sort Order
                        </label>
                        <input type="number" id="sort_order" name="sort_order" 
                               value="{{ old('sort_order', $dataPackage->sort_order) }}" 
                               min="0"
                               class="w-32 border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        @error('sort_order')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" 
                                   {{ $dataPackage->is_active ? 'checked' : '' }}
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
                            Update Package
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection