@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">برنامه پیشنهادی هوشمند</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">بر اساس وضعیت فعلی شما، بهترین اقدامات برای امروز پیشنهاد می‌شود.</p>
            </div>
            <a href="{{ route('suggestions.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-500/30 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                تولید پیشنهاد جدید
            </a>
        </div>

        <div class="space-y-4">
            @foreach($suggestions as $index => $suggestion)
                <div class="bg-white/70 dark:bg-[#151b2b]/80 backdrop-blur-xl rounded-3xl border border-white/60 dark:border-white/5 shadow-sm p-6 relative overflow-hidden mb-4">
                    <div class="flex gap-4 relative z-10">
                        <div class="w-10 h-10 shrink-0 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
                            {{ $index + 1 }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mt-1">
                            {!! str_replace(['**', '*'], ['<strong>', '</strong>'], e($suggestion)) !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection