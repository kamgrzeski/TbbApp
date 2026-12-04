<x-app-layout>

	<style>
        @media print {

            .no-print,
            nav,
            button,
            form,
            .status-section,
            .monitoring-section,
            .journal-section {
                display: none !important;
            }


            @page {
                size: A4;
                margin: 0.5cm;
            }

            body {
                background: white !important;
                color: black !important;
            }


            .py-12 { padding-top: 0 !important; padding-bottom: 0 !important; }
            .max-w-7xl { max-width: 100% !important; }
            .space-y-8 > * + * { margin-top: 0.5rem !important; }


            h2 { font-size: 1.5rem !important; }
            h3 { font-size: 1rem !important; }
            table { font-size: 9pt !important; }
            .p-4, .p-6 { padding: 0.25rem !important; }


            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
	</style>

	<x-slot name="header">
		<div class="flex flex-col gap-4 lg:flex-row lg:justify-between lg:items-center no-print">
			<div>
				<nav class="text-sm font-medium text-gray-500 mb-1 no-print">
					<a href="{{ route('recipe.index') }}" class="hover:text-blue-600 transition">Receptury</a> / Detale
				</nav>
				<h2 class="font-bold text-2xl text-gray-800 leading-tight">
					{{ $recipe->name }}
				</h2>
			</div>
			<div class="lg:hidden no-print" x-data="{ open: false }">
					<button type="button" @click="open = !open"
					        class="w-full inline-flex justify-between items-center px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 shadow-sm active:bg-gray-50">
						<span>Akcje warki</span>
						<svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
						</svg>
					</button>

					<div x-show="open" x-transition @click.outside="open = false"
					     class="mt-2 rounded-xl bg-white border border-gray-200 shadow-lg overflow-hidden divide-y divide-gray-100">
						<form action="{{ route('recipe.archive', $recipe) }}" method="POST">
							@csrf
							<button type="submit"
							        class="w-full text-left px-4 py-3 text-sm font-medium hover:bg-gray-50 {{ $recipe->is_archived ? 'text-amber-600' : 'text-gray-600' }}">
								{{ $recipe->is_archived ? 'Przywróć' : 'Archiwizuj' }}
							</button>
						</form>

						<a href="{{ route('recipe.clone', $recipe) }}"
						   class="block px-4 py-3 text-sm font-medium text-emerald-700 hover:bg-gray-50">
							Klonuj recepturę
						</a>

@unless($recipe->mashed_at)
						<a href="{{ route('recipe.edit', $recipe) }}"
						   class="block px-4 py-3 text-sm font-medium text-blue-700 hover:bg-gray-50">
							Edytuj recepturę
						</a>
@endunless

						<a href="{{ route('recipe.print', $recipe) }}" target="_blank"
						   class="block px-4 py-3 text-sm font-medium text-gray-800 hover:bg-gray-50">
							Drukuj (widok A4)
						</a>

						@unless($recipe->mashed_at)
						<a href="{{ route('recipe.excise-email', $recipe) }}"
						   class="block px-4 py-3 text-sm font-medium text-purple-700 hover:bg-gray-50">
							Generuj e-mail akcyzowy
						</a>
						@endunless

						<a href="{{ route('recipe.index') }}"
						   class="block px-4 py-3 text-sm font-medium text-gray-500 hover:bg-gray-50">
							Powrót
						</a>
					</div>
				</div>

				<div class="hidden lg:flex lg:space-x-3 no-print">
				<form action="{{ route('recipe.archive', $recipe) }}" method="POST" class="flex">
					@csrf
					<button type="submit"
					        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg font-semibold text-xs whitespace-nowrap uppercase tracking-widest shadow-md transition {{ $recipe->is_archived ? 'bg-amber-500 text-white hover:bg-amber-600' : 'bg-gray-500 text-white hover:bg-gray-600' }}">
						{{ $recipe->is_archived ? 'Przywróć' : 'Archiwizuj' }}
					</button>
				</form>

				<a href="{{ route('recipe.clone', $recipe) }}"
				   class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 shadow-md transition">
					Klonuj Recepturę
				</a>

@unless($recipe->mashed_at)
				<a href="{{ route('recipe.edit', $recipe) }}"
				   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 shadow-md transition">
					Edytuj Recepturę
				</a>
@endunless

				<a href="{{ route('recipe.print', $recipe) }}" target="_blank"
				   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 shadow-md transition">
					Drukuj (Widok A4)
				</a>

				@unless($recipe->mashed_at)
				<a href="{{ route('recipe.excise-email', $recipe) }}"
				   class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 shadow-md transition">
					Generuj e-mail akcyzowy
				</a>
				@endunless

				<a href="{{ route('recipe.index') }}"
				   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
					Powrót
				</a>
			</div>
		</div>
	</x-slot>

	@php
		$totalKg = $recipe->malts->sum('kg');
        $w1TotalKg = $recipe->malts->where('batch_number', 1)->sum('kg');
        $w2TotalKg = $recipe->malts->where('batch_number', 2)->sum('kg');

		$blg = $recipe->blg;

		$brix = $blg * 1.04 - 0.04;

        $formatDuration = function($start, $end = null) {
            if (!$start) return null;
            $end = $end ?: now();
            $diff = $start->diff($end);

            $parts = [];
            if ($diff->days > 0) $parts[] = $diff->days . 'd';
            if ($diff->h > 0) $parts[] = $diff->h . 'h';
            if ($diff->i > 0 || empty($parts)) $parts[] = $diff->i . 'm';

            return implode(' ', $parts);
        };
	@endphp

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">


			<div class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-100 mb-8 no-print">
				<div class="bg-gray-800 px-6 py-3 flex justify-between items-center text-white">
					<h3 class="text-sm font-bold uppercase tracking-widest flex items-center">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
						Harmonogram i Status Warki
					</h3>
					@if($recipe->yeast_pitched_at && $recipe->finished_at)
						<span class="text-green-400 text-xs font-bold uppercase italic">Całkowity czas: {{ $formatDuration($recipe->yeast_pitched_at, $recipe->finished_at) }}</span>
					@endif
				</div>
				<div class="p-6">
					<div class="grid grid-cols-2 md:grid-cols-5 gap-4 md:gap-6 text-center">

						<div class="p-2 md:p-3 border rounded-xl h-full {{ $recipe->mashed_at ? 'bg-orange-50 border-orange-200' : 'bg-gray-50 border-dashed' }}">
								<p class="text-[12px] font-bold text-gray-400 uppercase mb-2">Zasyp</p>
								@if($recipe->mashed_at)
									<p class="text-orange-700 font-black text-lg leading-none">{{ $recipe->mashed_at->format('d.m.Y H:i') }}</p>
										@unless($recipe->yeast_pitched_at)
											<form action="{{ route('recipe.status', $recipe) }}" method="POST" class="mt-3" onsubmit="return confirm('Ustawić datę zasypu na teraz?')">
												@csrf
												<input type="hidden" name="type" value="mash_update">
												<button type="submit" class="bg-white hover:bg-orange-100 text-orange-700 border border-orange-300 text-[11px] font-bold py-1 px-2 rounded-lg transition uppercase">Zaktualizuj datę na teraz</button>
											</form>
										@endunless
								@elseif($recipe->yeast_pitched_at)
									<p class="text-gray-400 text-[12px] font-bold uppercase">Brak daty zasypu</p>
								@else
									<form action="{{ route('recipe.status', $recipe) }}" method="POST">
										@csrf
										<input type="hidden" name="type" value="mash">
										<button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white text-[12px] font-bold py-2 px-3 rounded-lg transition uppercase">Wykonano zasyp</button>
									</form>
								@endif
							</div>

							<div class="p-2 md:p-3 border rounded-xl h-full {{ $recipe->yeast_pitched_at ? 'bg-amber-50 border-amber-200' : 'bg-gray-50 border-dashed' }}" x-data="{ editing: false }">
							<p class="text-[12px] font-bold text-gray-400 uppercase mb-2">Zadanie drożdży</p>
							@if($recipe->yeast_pitched_at)
								<p class="text-amber-700 font-black text-lg leading-none">{{ $recipe->yeast_pitched_at->format('d.m.Y H:i') }}</p>
								@unless($recipe->primary_fermentation_start)
									<div x-data="{ open: false }" class="mt-3 space-y-2 text-center">
										<div class="flex flex-wrap justify-center gap-2">
											<button type="button" x-show="!open" @click="open = true" class="bg-white hover:bg-amber-100 text-amber-700 border border-amber-300 text-[11px] font-bold py-1 px-2 rounded-lg transition uppercase">Zaktualizuj datę</button>
										</div>
										<form x-show="open" x-cloak action="{{ route('recipe.status', $recipe) }}" method="POST" class="space-y-2">
											@csrf
											<input type="hidden" name="type" value="yeast_update">
											<input type="datetime-local" name="yeast_pitched_at" value="{{ $recipe->yeast_pitched_at->format('Y-m-d\TH:i') }}"
												   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
											<div class="flex gap-2">
												<button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
												<button type="button" @click="open = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
											</div>
										</form>
									</div>
								@endunless
							@else
								<form action="{{ route('recipe.status', $recipe) }}" method="POST">
									@csrf
									<input type="hidden" name="type" value="yeast">
									<button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-[12px] font-bold py-2 px-3 rounded-lg transition uppercase {{ !$recipe->mashed_at ? 'opacity-40' : '' }}" {{ !$recipe->mashed_at ? 'disabled' : '' }}>Zadaj drożdże</button>
								</form>
							@endif
						</div>

						<div class="p-2 md:p-3 border rounded-xl h-full {{ $recipe->primary_fermentation_start ? 'bg-blue-50 border-blue-200' : 'bg-gray-50 border-dashed' }}">
							<p class="text-[12px] font-bold text-gray-400 uppercase mb-2">Fermentacja burzliwa</p>
							@if($recipe->primary_fermentation_start)
								<p class="text-blue-700 font-black text-lg leading-none">{{ $recipe->primary_fermentation_start->format('d.m.Y H:i') }}</p>
								<div class="mt-2 inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-[12px] font-bold">
									@if($recipe->secondary_fermentation_start)
										Czas trwania: {{ $formatDuration($recipe->primary_fermentation_start, $recipe->secondary_fermentation_start) }}
									@else
										Trwa: {{ $formatDuration($recipe->primary_fermentation_start) }}
									@endif
								</div>
							@else
								<form action="{{ route('recipe.status', $recipe) }}" method="POST">
									@csrf
									<input type="hidden" name="type" value="primary">
									<button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-[12px] font-bold py-2 px-3 rounded-lg transition {{ !$recipe->yeast_pitched_at ? 'opacity-40' : '' }}" {{ !$recipe->yeast_pitched_at ? 'disabled' : '' }}>START BURZLIWA</button>
								</form>
							@endif
						</div>

						<div class="p-2 md:p-3 border rounded-xl h-full {{ $recipe->secondary_fermentation_start ? 'bg-purple-50 border-purple-200' : 'bg-gray-50 border-dashed' }}">
							<p class="text-[12px] font-bold text-gray-400 uppercase mb-2">Fermentacja cicha</p>
							@if($recipe->secondary_fermentation_start)
								<p class="text-purple-700 font-black text-lg leading-none">{{ $recipe->secondary_fermentation_start->format('d.m.Y H:i') }}</p>
								<div class="mt-2 inline-block px-2 py-1 bg-purple-100 text-purple-800 rounded text-[12px] font-bold">
									@if($recipe->finished_at)
										Czas trwania: {{ $formatDuration($recipe->secondary_fermentation_start, $recipe->finished_at) }}
										@if($recipe->finished_at)
										<p>
											Od rozlewu mineło: {{ $formatDuration($recipe->finished_at) }}
										</p>
										@endif
									@else
										Trwa: {{ $formatDuration($recipe->secondary_fermentation_start) }}
									@endif
								</div>
							@else
								<form action="{{ route('recipe.status', $recipe) }}" method="POST">
									@csrf
									<input type="hidden" name="type" value="secondary">
									<button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white text-[12px] font-bold py-2 px-3 rounded-lg transition {{ !$recipe->primary_fermentation_start ? 'opacity-40' : '' }}" {{ !$recipe->primary_fermentation_start ? 'disabled' : '' }}>START CICHA</button>
								</form>
							@endif
						</div>

						<div class="p-2 md:p-3 border rounded-xl h-full {{ $recipe->finished_at ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-dashed' }}">
							<p class="text-[12px] font-bold text-gray-400 uppercase mb-2">Koniec</p>
							@if($recipe->finished_at)
								<p class="text-green-700 font-black text-lg leading-none">{{ $recipe->finished_at->format('d.m.Y H:i') }}</p>
								<p class="text-green-600 text-[12px] font-bold mt-1 uppercase italic">Piwo trafiło do chłodni</p>
							@else
								<form action="{{ route('recipe.status', $recipe) }}" method="POST">
									@csrf
									<input type="hidden" name="type" value="finish">
									<button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-[12px] font-bold py-2 px-3 rounded-lg transition {{ !$recipe->secondary_fermentation_start ? 'opacity-40' : '' }}" {{ !$recipe->secondary_fermentation_start ? 'disabled' : '' }}>ZAKOŃCZ</button>
								</form>
							@endif
						</div>
					</div>
				</div>
			</div>

			<!-- KLUCZOWE PARAMETRY -->
			<div class="bg-white overflow-hidden shadow-md sm:rounded-xl border border-gray-100">
				<div class="bg-gray-50/50 border-b border-gray-100 px-6 py-4">
					<h3 class="text-lg font-bold text-gray-800 flex items-center">
						<svg class="w-5 h-5 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
								  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
							</path>
						</svg>
						Kluczowe parametry warki - {{ $recipe->name }} - Numer tanka: {{ $recipe->tank_number }}
					</h3>
				</div>

				<div class="p-4 md:p-6 no-print">
					<div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-3">

						<div class="relative group p-2 md:p-3 bg-gradient-to-br from-blue-50 to-white border border-blue-100 rounded-xl md:rounded-2xl transition-all shadow-sm">
							<p class="text-[12px] md:text-xs font-black text-blue-600 uppercase tracking-tighter md:tracking-wider mb-0.5">
								Objętość
							</p>
							<div class="flex items-baseline">
                    <span class="text-lg md:text-2xl font-black text-gray-900">
                        {{ $recipe->volume }}
                    </span>
								<span class="ml-1 text-sm md:text-xl font-bold text-gray-500">L</span>
							</div>
						</div>

						<div class="relative group p-2 md:p-3 bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 rounded-xl md:rounded-2xl transition-all shadow-sm">
							<p class="text-[12px] md:text-xs font-black text-emerald-600 uppercase tracking-tighter md:tracking-wider mb-0.5">
								Wydajność
							</p>
							<div class="flex items-baseline">
                    <span class="text-lg md:text-2xl font-black text-gray-900">
                        {{ $recipe->efficiency }}
                    </span>
								<span class="ml-1 text-sm md:text-xl font-bold text-gray-500">%</span>
							</div>
						</div>

						<div class="relative group p-2 md:p-3 bg-gradient-to-br from-amber-50 to-white border border-amber-100 rounded-xl md:rounded-2xl transition-all shadow-sm"
							x-data="{ editing: false, blg: '{{ number_format((float) $blg, 2, '.', '') }}', brix: '{{ number_format((float) $brix, 2, '.', '') }}' }">
							<div class="flex items-center justify-between mb-0.5">
								<p class="text-[12px] md:text-xs font-black text-amber-600 uppercase tracking-tighter md:tracking-wider">
									Gęstość
								</p>
								<button type="button" x-show="!editing" @click="editing = true"
										class="no-print text-[10px] font-black uppercase text-amber-700 hover:underline">Edytuj</button>
							</div>

							<div x-show="!editing" class="flex flex-col gap-1.5">
								<div class="flex items-baseline gap-1">
									<span class="text-base md:text-xl font-black text-gray-900 leading-none">{{ number_format($blg, 1) }}</span>
									<span class="text-[11px] md:text-sm font-bold text-gray-400">°Blg</span>
								</div>
								<div class="flex items-baseline gap-1">
									<span class="text-xs md:text-sm font-black text-amber-600 leading-none">{{ number_format($brix, 1) }}</span>
									<span class="text-[10px] md:text-xs font-bold text-amber-500">°Brix</span>
								</div>
							</div>

							<form x-show="editing" x-cloak method="POST" action="{{ route('recipe.parameter', $recipe) }}" class="space-y-2">
								@csrf
								@method('PATCH')
								<input type="hidden" name="field" value="blg">
								<input type="hidden" name="value" :value="blg">

								<div class="flex items-center gap-1">
									<input type="number" step="0.01" min="0" max="100" x-model="blg"
										   @input="brix = ((parseFloat(blg) || 0) * 1.04 - 0.04).toFixed(2)"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-gray-500">°Blg</span>
								</div>
								<div class="flex items-center gap-1">
									<input type="number" step="0.01" x-model="brix"
										   @input="blg = (((parseFloat(brix) || 0) + 0.04) / 1.04).toFixed(2)"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-amber-600">°Brix</span>
								</div>

								<div class="flex gap-2">
									<button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
									<button type="button" @click="editing = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
								</div>
							</form>
						</div>
						</div>
						<div class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-3 mt-2 md:mt-3">

						<div class="relative group p-2 md:p-3 bg-orange-100 border border-orange-300 rounded-xl md:rounded-2xl transition-all shadow-sm"
							x-data="{ editing: false }">
							<div class="flex items-center justify-between mb-0.5">
								<p class="text-[12px] md:text-xs font-black text-orange-800 uppercase tracking-tighter md:tracking-wider">Temp. zacierania</p>
								<button type="button" x-show="!editing" @click="editing = true"
										class="no-print text-[10px] font-black uppercase text-orange-800 hover:underline">Edytuj</button>
							</div>

							<div x-show="!editing" class="flex items-baseline">
								<span class="text-lg md:text-2xl font-black text-orange-950">{{ $recipe->mash_temperature ?? '—' }}</span>
								<span class="ml-1 text-sm md:text-xl font-bold text-orange-700">°C</span>
							</div>

							<form x-show="editing" x-cloak method="POST" action="{{ route('recipe.parameter', $recipe) }}" class="space-y-2">
								@csrf
								@method('PATCH')
								<input type="hidden" name="field" value="mash_temperature">
								<div class="flex items-center gap-1">
									<input type="number" name="value" step="0.1" min="-5" max="100"
										   value="{{ $recipe->mash_temperature }}"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-orange-700">°C</span>
								</div>
								<div class="flex gap-2">
									<button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
									<button type="button" @click="editing = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
								</div>
							</form>
						</div>


						<div class="relative group p-2 md:p-3 bg-purple-100 border border-purple-300 rounded-xl md:rounded-2xl transition-all shadow-sm"
							x-data="{ editing: false }">
							<div class="flex items-center justify-between mb-0.5">
								<p class="text-[12px] md:text-xs font-black text-purple-700 uppercase tracking-tighter md:tracking-wider">
									Temp. zadania drożdży
								</p>
								<button type="button" x-show="!editing" @click="editing = true"
										class="no-print text-[10px] font-black uppercase text-purple-700 hover:underline">Edytuj</button>
							</div>

							<div x-show="!editing" class="flex items-baseline">
								<span class="text-lg md:text-2xl font-black text-purple-950">
									{{ $recipe->yeast_pitch_temperature !== null ? round($recipe->yeast_pitch_temperature, 2) : '—' }}
								</span>
								<span class="ml-1 text-sm md:text-xl font-bold text-purple-600">°C</span>
							</div>

							<form x-show="editing" x-cloak method="POST" action="{{ route('recipe.parameter', $recipe) }}" class="space-y-2">
								@csrf
								@method('PATCH')
								<input type="hidden" name="field" value="yeast_pitch_temperature">
								<div class="flex items-center gap-1">
									<input type="number" name="value" step="0.1" min="-5" max="50"
										   value="{{ $recipe->yeast_pitch_temperature }}"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-purple-600">°C</span>
								</div>
								<div class="flex gap-2">
									<button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
									<button type="button" @click="editing = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
								</div>
							</form>
						</div>

						<div class="relative group p-2 md:p-3 bg-cyan-100 border border-cyan-300 rounded-xl md:rounded-2xl transition-all shadow-sm"
							x-data="{ editing: false }">
							<div class="flex items-center justify-between mb-0.5">
								<p class="text-[12px] md:text-xs font-black text-cyan-800 uppercase tracking-tighter md:tracking-wider">Temp. fermentacji</p>
								<button type="button" x-show="!editing" @click="editing = true"
										class="no-print text-[10px] font-black uppercase text-cyan-800 hover:underline">Edytuj</button>
							</div>

							<div x-show="!editing" class="flex items-baseline">
								<span class="text-lg md:text-2xl font-black text-cyan-950">{{ $recipe->fermentation_temperature ?? '—' }}</span>
								<span class="ml-1 text-sm md:text-xl font-bold text-cyan-700">°C</span>
							</div>

							<form x-show="editing" x-cloak method="POST" action="{{ route('recipe.parameter', $recipe) }}" class="space-y-2">
								@csrf
								@method('PATCH')
								<input type="hidden" name="field" value="fermentation_temperature">
								<div class="flex items-center gap-1">
									<input type="number" name="value" step="0.1" min="-5" max="50"
										   value="{{ $recipe->fermentation_temperature }}"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-cyan-700">°C</span>
								</div>
								<div class="flex gap-2">
									<button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
									<button type="button" @click="editing = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
								</div>
							</form>
						</div>

						<div class="relative group p-2 md:p-3 bg-sky-100 border border-sky-300 rounded-xl md:rounded-2xl transition-all shadow-sm"
							x-data="{ editing: false }">
							<div class="flex items-center justify-between mb-0.5">
								<p class="text-[12px] md:text-xs font-black text-sky-800 uppercase tracking-tighter md:tracking-wider">Temp. wody lodowej po zakończeniu</p>
								<button type="button" x-show="!editing" @click="editing = true"
										class="no-print text-[10px] font-black uppercase text-sky-800 hover:underline">Edytuj</button>
							</div>

							<div x-show="!editing" class="flex items-baseline">
								<span class="text-lg md:text-2xl font-black text-sky-950">{{ $recipe->ice_water_temperature ?? '—' }}</span>
								<span class="ml-1 text-sm md:text-xl font-bold text-sky-700">°C</span>
							</div>

							<form x-show="editing" x-cloak method="POST" action="{{ route('recipe.parameter', $recipe) }}" class="space-y-2">
								@csrf
								@method('PATCH')
								<input type="hidden" name="field" value="ice_water_temperature">
								<div class="flex items-center gap-1">
									<input type="number" name="value" step="0.1" min="-5" max="50"
										   value="{{ $recipe->ice_water_temperature }}"
										   class="w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-sm shadow-sm">
									<span class="text-xs font-bold text-sky-700">°C</span>
								</div>
								<div class="flex gap-2">
									<button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Zapisz</button>
									<button type="button" @click="editing = false" class="bg-white border border-gray-300 text-gray-600 text-[10px] font-bold py-0.5 px-1.5 rounded transition uppercase leading-tight">Anuluj</button>
								</div>
							</form>
						</div>

					</div>
				</div>
			</div>

			<div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100">
				<div class="bg-blue-50 border-b border-blue-100 px-6 py-4">
					<h3 class="font-bold text-blue-800 uppercase tracking-widest text-sm">Zasyp Warka 1 (500L)</h3>
				</div>
				<div class="overflow-x-auto">
					<table class="min-w-full divide-y divide-gray-200">
						<thead class="bg-gray-50/50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
						<tr>
							<th class="px-6 py-3 text-left">Nazwa słodu</th>
							<th class="px-6 py-3">Masa (kg)</th>
							<th class="px-6 py-3 text-orange-600 italic">Worki (25kg)</th>
							<th class="px-6 py-3">Ekstrakt</th>
							<th class="px-6 py-3">Udział %</th>
						</tr>
						</thead>
						<tbody class="bg-white divide-y divide-gray-200 text-center">
						@foreach($recipe->malts->where('batch_number', 1) as $malt)
							<tr>
								<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-left">{{ $malt->name }}</td>
								<td class="px-6 py-4 text-sm font-bold">{{ number_format($malt->kg, 2) }} kg</td>
								<td class="px-6 py-4 text-sm font-bold text-orange-600">{{ ceil($malt->kg / 25) }} szt.</td>
								<td class="px-6 py-4 text-sm text-gray-500">{{ $malt->maltStock->extract ?? '—' }} %</td>
								<td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                        {{ $w1TotalKg > 0 ? number_format(($malt->kg / $w1TotalKg) * 100, 1) : 0 }} %
                                    </span>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot class="bg-gray-50">
						<tr>
							<td class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Suma Warka 1:</td>
							<td class="px-6 py-3 text-center font-black text-gray-900">{{ number_format($w1TotalKg, 2) }} kg</td>
							<td colspan="3" class="px-6 py-3 text-sm text-blue-700 font-bold italic">Łącznie worków: {{ ceil($w1TotalKg / 25) }} szt.</td>
						</tr>
						</tfoot>
					</table>
				</div>
			</div>

			@if($recipe->batch_count == 2)
			<div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100">
				<div class="bg-blue-50 border-b border-blue-100 px-6 py-4">
					<h3 class="font-bold text-blue-800 uppercase tracking-widest text-sm">Zasyp Warka 2 (500L)</h3>
				</div>
				<div class="overflow-x-auto">
					<table class="min-w-full divide-y divide-gray-200">
						<thead class="bg-gray-50/50 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
						<tr>
							<th class="px-6 py-3 text-left">Nazwa słodu</th>
							<th class="px-6 py-3">Masa (kg)</th>
							<th class="px-6 py-3 text-orange-600 italic">Worki (25kg)</th>
							<th class="px-6 py-3">Ekstrakt</th>
							<th class="px-6 py-3">Udział %</th>
						</tr>
						</thead>
						<tbody class="bg-white divide-y divide-gray-200 text-center">
						@foreach($recipe->malts->where('batch_number', 2) as $malt)
							<tr>
								<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-left">{{ $malt->name }}</td>
								<td class="px-6 py-4 text-sm font-bold">{{ number_format($malt->kg, 2) }} kg</td>
								<td class="px-6 py-4 text-sm font-bold text-orange-600">{{ ceil($malt->kg / 25) }} szt.</td>
								<td class="px-6 py-4 text-sm text-gray-500">{{ $malt->maltStock->extract ?? '—' }} %</td>
								<td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                        {{ $w2TotalKg > 0 ? number_format(($malt->kg / $w2TotalKg) * 100, 1) : 0 }} %
                                    </span>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot class="bg-gray-50">
						<tr>
							<td class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Suma Warka 1:</td>
							<td class="px-6 py-3 text-center font-black text-gray-900">{{ number_format($w2TotalKg, 2) }} kg</td>
							<td colspan="3" class="px-6 py-3 text-sm text-blue-700 font-bold italic">Łącznie worków: {{ ceil($w2TotalKg / 25) }} szt.</td>
						</tr>
						</tfoot>
					</table>
				</div>
			</div>
			@endif

			@foreach($recipe->hops->groupBy('batch_number')->filter(fn($hops, $batch) => $batch <= ($recipe->batch_count ?: 1)) as $batch => $hops)
				<div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100 mb-6">
					<div class="bg-amber-600 border-b border-amber-700 px-6 py-3 flex justify-between items-center text-white">
						<h3 class="font-bold uppercase tracking-widest text-xs">Chmielenie - Warka {{ $batch }}</h3>
						<span class="text-[10px] bg-amber-700 px-2 py-1 rounded">{{ $hops->sum('amount') }} g</span>
					</div>
					<div class="overflow-x-auto">
						<table class="min-w-full divide-y divide-gray-200 text-center text-sm">
							<thead class="bg-amber-50 text-[10px] font-bold text-amber-700 uppercase">
							<tr>
								<th class="px-6 py-2 text-left">Chmiel</th>
								<th class="px-6 py-2">Ilość</th>
								<th class="px-6 py-2">Alfa-kwasy</th>
								<th class="px-6 py-2">Czas</th>
							</tr>
							</thead>
							<tbody class="bg-white divide-y divide-gray-200">
							@foreach($hops as $hop)
								<tr class="{{ $hop->is_active ? '' : 'opacity-50 grayscale' }}">
									<td class="px-6 py-3 text-left">{{ $hop->name }}</td>
									<td class="px-6 py-3 font-bold">{{ $hop->amount }} g</td>
									<td class="px-6 py-3">{{ $hop->alpha_acids }} %</td>
									<td class="px-6 py-3 text-center">
										<span class="px-2 py-1 rounded bg-amber-100 text-amber-800 font-bold">{{ $hop->time }} min</span>
									</td>
								</tr>
							@endforeach
							</tbody>
						<tfoot class="bg-gray-50">
						<tr>
							<td class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Suma Warka {{ $batch }}:</td>
							<td class="px-6 py-3 font-black text-gray-900">{{ $hops->sum('amount') }} g</td>
							<td colspan="2" class="px-6 py-3 text-sm text-amber-700 font-bold italic">Łącznie odmian: {{ $hops->count() }} szt.</td>
						</tr>
						</tfoot>
						</table>
					</div>
				</div>
			@endforeach

			<!-- MONITORING ODFERMENTOWANIA -->
			<div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100 mb-8 no-print">
				<div class="bg-blue-900 px-6 py-4 flex items-center justify-between">
					<h3 class="text-white font-bold flex items-center">
						<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
						Poziom odfermentowania BRIX
					</h3>
					@php
						$platoToBrix = fn($plato) => $plato * 1.04 - 0.04;

						$latestReading = $recipe->gravityReadings->first();
						$ogBrix = $platoToBrix($blg);
						$fgBrix = $latestReading ? $platoToBrix($latestReading->value) : $ogBrix;
						$attenuation = ($ogBrix > 0 && $latestReading) ? (($ogBrix - $fgBrix) / $ogBrix) * 100 : 0;

                        $og = $blg;
						$fg = $latestReading ? $latestReading->value : $og;

                        $abv = ($og > 0) ? ($og - $fg) / 1.938 : 0;
					@endphp
					<span class="text-white text-xs uppercase tracking-widest font-bold">Poziom odfermentowania - {{ number_format($attenuation, 1) }}%</span>
					<span class="text-white text-xs uppercase tracking-widest font-bold">Alkohol -  {{ number_format($abv, 2) }}%</span>
				</div>

				<div class="p-6">
					<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
						<!-- Formularz dodawania pomiaru -->
						<div class="md:col-span-1 bg-gray-50 p-4 rounded-xl border border-gray-200">
							<form action="{{ route('gravity.store', $recipe) }}" method="POST">
								@csrf
								<label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nowy pomiar BLG</label>
								<div class="flex space-x-2">
									<input type="number" name="value" step="0.01" required
										   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
										   placeholder="np. 3.50">
									<button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-bold text-sm">
										+
									</button>
								</div>
								<p class="text-[10px] text-gray-400 mt-2 italic">Zapisz aktualną gęstość brzeczki w tanku.</p>
							</form>
						</div>

						<div class="md:col-span-3">
							<div class="flex flex-wrap gap-4">
								@forelse($recipe->gravityReadings as $reading)
									<div class="bg-white border border-blue-100 rounded-xl p-3 shadow-sm flex items-center space-x-4">
										<div class="bg-blue-50 rounded-lg p-2">
											<span class="text-blue-800 font-black text-lg">{{ number_format($platoToBrix($reading->value), 2) }}</span>
											<span class="text-blue-400 text-xs font-bold">°Brix</span>
										</div>
										<div>
											<p class="text-[10px] text-gray-400 uppercase font-bold">{{ $reading->created_at->format('d.m.Y') }}</p>
											<p class="text-xs font-medium text-gray-600">{{ $reading->created_at->format('H:i') }}</p>
										</div>
									</div>
								@empty
									<div class="w-full text-center py-4 text-gray-400 italic border-2 border-dashed border-gray-50 rounded-xl">
										Brak pomiarów odfermentowania.
									</div>
								@endforelse
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- DZIENNIK WARZENIA -->
			<div class="bg-white shadow-md sm:rounded-xl overflow-hidden border border-gray-100 no-print">
				<div class="bg-gray-800 px-6 py-4 flex items-center justify-between">
					<h3 class="text-white font-bold flex items-center uppercase tracking-widest text-xs">Dziennik warzenia & Notatki</h3>
					<span class="text-gray-400 text-[10px] font-bold">{{ $recipe->comments->count() }} WPISÓW</span>
				</div>

				<div class="p-6">
					<form action="{{ route('comments.store', $recipe) }}" method="POST" class="mb-8 no-print">
						@csrf
						<textarea name="body" rows="3" required class="w-full border-gray-200 rounded-xl p-4 text-sm focus:border-blue-500 focus:ring-1" placeholder="Dodaj notatkę z procesu..."></textarea>
						<div class="mt-3 flex justify-end">
							<button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold text-xs hover:bg-blue-700 transition shadow-lg">DODAJ WPIS</button>
						</div>
					</form>

					<div class="space-y-6">
						@forelse($recipe->comments as $comment)
							<div class="flex items-start space-x-4">
								<div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500 text-sm shadow-inner">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</div>
								<div class="flex-1 bg-gray-50 border border-gray-100 rounded-2xl p-4 relative shadow-sm">
									<div class="flex items-center justify-between mb-2">
										<h4 class="text-sm font-bold text-gray-900">{{ $comment->user->name }}</h4>
										@php
											$hours = (int) $comment->created_at->diffInHours(now());
											$days  = (int) $comment->created_at->diffInDays(now());
										@endphp

										<time class="text-[10px] font-bold text-gray-400">
											{{ $comment->created_at->format('d.m.Y H:i') }}
											(
											{{ $hours }}
											{{ $hours == 1 ? 'godzina' : ($hours >= 2 && $hours <= 4 ? 'godziny' : 'godzin') }} /
											{{ $days }}
											{{ $days == 1 ? 'dzień' : 'dni' }} temu
											)
										</time>
									</div>
									<p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ $comment->body }}</p>
								</div>
							</div>
						@empty
							<div class="text-center py-8 text-gray-400 italic">Brak wpisów.</div>
						@endforelse
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
