@extends('layouts.app')

@section('title', 'Mulai Asesmen — CompMap')
@section('page-title', 'Asesmen Kompetensi')

@section('content')
<div x-data="assessmentWizard()" x-cloak class="space-y-6">

    {{-- ═══════════════════════════════════════════════
         STEPPER HEADERS
         ═══════════════════════════════════════════════ --}}
    <div class="glass-panel rounded-2xl p-4 shadow-sm border border-white/40" id="stepper-bar">
        {{-- Step indicators --}}
        <div class="flex items-center gap-1 overflow-x-auto pb-3">
            @foreach($dimensions as $index => $dim)
            <button @click="goToStep({{ $index }})"
                    :class="{
                        'stepper-item active': currentStep === {{ $index }},
                        'stepper-item completed': currentStep > {{ $index }},
                        'stepper-item': currentStep < {{ $index }}
                    }"
                    class="flex-shrink-0">
                <span x-show="currentStep > {{ $index }}" class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 bg-coklat-400">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <span x-show="currentStep <= {{ $index }}" class="text-xs font-bold text-coklat-400" x-text="'0' + {{ $index + 1 }}"></span>
                <span class="text-xs text-coklat-400">{{ Str::limit($dim->name, 18) }}</span>
            </button>
            @endforeach
        </div>

        {{-- Progress Bar --}}
        <div class="flex items-center gap-3 pt-3 border-t border-beige-100">
            <div class="progress-bar flex-1">
                <div class="progress-bar-fill progress-bar-fill-lilac" :style="'width: ' + overallProgress + '%'"></div>
            </div>
            <span class="text-xs font-semibold flex-shrink-0 text-coklat-200" x-text="overallProgress + '% selesai'"></span>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         DIMENSION HEADER CARD
         ═══════════════════════════════════════════════ --}}
    @foreach($dimensions as $index => $dim)
    <template x-if="currentStep === {{ $index }}">
        <div class="rounded-2xl p-6 animate-fade-in-up cm-gradient-primary animate-gradient-x shadow-lg relative overflow-hidden" id="dim-header-{{ $dim->slug }}">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl lg:text-2xl font-serif font-bold text-white relative z-10">
                        Dimensi {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}: {{ $dim->name }}
                    </h2>
                    <p class="text-sm mt-1 text-white/90 relative z-10">
                        {{ $dim->item_count }} item — Bobot {{ $dim->weight * 100 }}%
                    </p>
                    <p class="text-xs mt-2 italic text-white/80 relative z-10">
                        {{ $dim->description }}
                    </p>
                </div>
                <span class="badge bg-white/20 text-white backdrop-blur-sm border border-white/30 relative z-10">
                    Sedang Dikerjakan
                </span>
            </div>
        </div>
    </template>
    @endforeach

    {{-- ═══════════════════════════════════════════════
         QUESTIONS FORM
         ═══════════════════════════════════════════════ --}}
    <form action="{{ route('assessment.store') }}" method="POST" id="assessment-form" @submit.prevent="submitForm">
        @csrf

        @foreach($dimensions as $dimIndex => $dim)
            @foreach($dim->questions as $qIndex => $question)
            <template x-if="currentStep === {{ $dimIndex }}">
                <div class="card p-5 lg:p-6 animate-fade-in-up hover-scale" style="animation-delay: {{ $qIndex * 0.05 }}s;"
                     id="question-{{ $question->id }}">
                    {{-- Question Header --}}
                    <div class="mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-lilac-300">Item {{ $qIndex + 1 }}</span>
                        <p class="text-sm lg:text-base font-semibold mt-1 text-coklat-400">
                            {{ $question->text }}
                        </p>
                    </div>

                    {{-- Scale Options (5 boxes) --}}
                    <div class="flex flex-wrap gap-2 lg:gap-3">
                        @php
                            $scales = [
                                ['value' => '0', 'label' => 'Belum Pernah'],
                                ['value' => '0.25', 'label' => 'Pernah Dengar'],
                                ['value' => '0.5', 'label' => 'Paham Konsep'],
                                ['value' => '0.75', 'label' => 'Bisa Praktek'],
                                ['value' => '1', 'label' => 'Mahir/Expert'],
                            ];
                        @endphp

                        @foreach($scales as $scale)
                        <label class="scale-option flex-1 min-w-[80px] cursor-pointer active:scale-95 hover:shadow-md transition-all duration-200"
                               :class="{ 'selected animate-glow-pulse': responses['{{ $question->id }}'] === '{{ $scale['value'] }}' }"
                               @click="setResponse('{{ $question->id }}', '{{ $scale['value'] }}')">
                            <input type="radio"
                                   name="responses[{{ $question->id }}]"
                                   value="{{ $scale['value'] }}"
                                   class="sr-only"
                                   :checked="responses['{{ $question->id }}'] === '{{ $scale['value'] }}'">
                            <span class="scale-value">{{ $scale['value'] }}</span>
                            <span class="scale-label">{{ $scale['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </template>
            @endforeach
        @endforeach

        {{-- Hidden inputs for form submission --}}
        <template x-for="(value, key) in responses" :key="key">
            <input type="hidden" :name="'responses[' + key + ']'" :value="value">
        </template>
    </form>

    {{-- ═══════════════════════════════════════════════
         NAVIGATION BAR (Sticky Bottom)
         ═══════════════════════════════════════════════ --}}
    <div class="sticky bottom-0 bg-white/95 dark:bg-slate-900/95 backdrop-blur-sm border-t border-beige-300 rounded-t-2xl p-4 -mx-6 lg:-mx-8 px-6 lg:px-8" id="nav-bar-bottom">
        <div class="flex items-center justify-between">
            {{-- Previous Button --}}
            <button @click="prevStep()"
                    x-show="currentStep > 0"
                    class="btn btn-outline rounded-xl" type="button">
                ← Sebelumnya
            </button>
            <div x-show="currentStep === 0"></div>

            {{-- Progress Indicator --}}
            <span class="text-xs font-semibold text-coklat-200"
                  x-text="'Dimensi ' + (currentStep + 1) + ' dari ' + totalSteps"></span>

            {{-- Next / Submit Button --}}
            <button x-show="currentStep < totalSteps - 1"
                    @click="nextStep()"
                    class="btn btn-primary rounded-xl" type="button">
                Selanjutnya →
            </button>
            <button x-show="currentStep === totalSteps - 1"
                    @click="submitForm()"
                    class="btn btn-lilac rounded-xl" type="button"
                    :disabled="!isComplete">
                Selesai & Hitung IK ✨
            </button>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // Dimension question counts for progress tracking
    const dimensionQuestionIds = @json($dimensions->mapWithKeys(function($dim, $index) {
        return [$index => $dim->questions->pluck('id')->toArray()];
    }));

    const totalQuestions = {{ $dimensions->sum('item_count') }};
    const totalSteps = {{ $dimensions->count() }};

    function assessmentWizard() {
        return {
            currentStep: 0,
            totalSteps: totalSteps,
            responses: {},

            get overallProgress() {
                const answered = Object.keys(this.responses).length;
                return Math.round((answered / totalQuestions) * 100);
            },

            get isComplete() {
                return Object.keys(this.responses).length >= totalQuestions;
            },

            get isCurrentStepComplete() {
                const currentIds = dimensionQuestionIds[this.currentStep] || [];
                return currentIds.every(id => this.responses[id] !== undefined);
            },

            setResponse(questionId, value) {
                this.responses[questionId] = value;
            },

            nextStep() {
                if (!this.isCurrentStepComplete) {
                    alert('Silakan jawab semua pertanyaan pada dimensi ini sebelum melanjutkan.');
                    return;
                }
                if (this.currentStep < this.totalSteps - 1) {
                    this.currentStep++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            prevStep() {
                if (this.currentStep > 0) {
                    this.currentStep--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            goToStep(step) {
                // Only allow going to completed or current steps
                if (step <= this.currentStep) {
                    this.currentStep = step;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },

            submitForm() {
                if (!this.isComplete) {
                    alert('Masih ada pertanyaan yang belum dijawab. Silakan lengkapi semua dimensi.');
                    return;
                }

                // Build form data and submit
                const form = document.getElementById('assessment-form');
                const formData = new FormData(form);

                // Add responses to form
                for (const [key, value] of Object.entries(this.responses)) {
                    formData.set('responses[' + key + ']', value);
                }

                // Create a real form submission
                const hiddenForm = document.createElement('form');
                hiddenForm.method = 'POST';
                hiddenForm.action = form.action;
                hiddenForm.style.display = 'none';

                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = document.querySelector('meta[name="csrf-token"]')?.content || form.querySelector('input[name="_token"]').value;
                hiddenForm.appendChild(csrfInput);

                // Add responses
                for (const [key, value] of Object.entries(this.responses)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'responses[' + key + ']';
                    input.value = value;
                    hiddenForm.appendChild(input);
                }

                document.body.appendChild(hiddenForm);
                hiddenForm.submit();
            }
        };
    }
</script>
@endsection
