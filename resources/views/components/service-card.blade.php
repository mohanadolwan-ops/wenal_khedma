@props(['service'])

@php
    $document = $service->documents->first();
    $imageUrl = $document ? $document->file_url : asset('default-service.png');
@endphp

<div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200 hover:shadow-xl hover:border-slate-300 transition-all duration-300 flex flex-col h-full group">
    
    <!-- Image Header -->
    <div class="relative h-48 w-full bg-slate-100 overflow-hidden">
        <img src="{{ $imageUrl }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onError="this.src='{{ asset('default-service.png') }}'">
        
        <!-- Category Badge -->
        <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-md text-slate-800 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
            {{ $service->category->name ?? 'خدمة' }}
        </span>

        <!-- Verified Badge -->
        @if($service->is_verified)
            <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1">
                <i class="fa-solid fa-circle-check"></i> موثقة
            </span>
        @endif
    </div>

    <!-- Content Body -->
    <div class="p-5 flex flex-col flex-grow justify-between space-y-4">
        <div>
            <!-- Status & Title -->
            <div class="flex items-center justify-between gap-2 mb-2">
                @include('components.status-badge', ['status' => $service->current_status])
                
                @if($service->phone)
                    <span class="text-xs text-slate-500 font-medium dir-ltr inline-flex items-center gap-1">
                        <i class="fa-solid fa-phone text-slate-400"></i> {{ $service->phone }}
                    </span>
                @endif
            </div>

            <h3 class="font-extrabold text-slate-900 text-lg group-hover:text-emerald-600 transition-colors line-clamp-1">
                <a href="{{ route('services.show', $service->service_id) }}">
                    {{ $service->name }}
                </a>
            </h3>

            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                {{ $service->description ?? 'لا يوجد وصف تفصيلي متوفر حالياً لهذه الخدمة.' }}
            </p>
        </div>

        <!-- Location & Footer -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <div class="flex items-center gap-1 text-slate-600 truncate font-semibold">
                <i class="fa-solid fa-location-dot text-rose-500"></i>
                <span>{{ $service->location->city ?? 'غزة' }}</span>
                @if($service->location->area)
                    <span class="text-slate-400 font-normal">({{ $service->location->area }})</span>
                @endif
            </div>

            <a href="{{ route('services.show', $service->service_id) }}" 
               class="bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 font-bold px-3 py-1.5 rounded-xl transition-colors flex items-center gap-1">
                <span>التفاصيل</span>
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
            </a>
        </div>

    </div>

</div>
