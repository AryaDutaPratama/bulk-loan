@php
    // $currentStep wajib dikirim dari controller
@endphp

<div class="stepper">
    <div class="step {{ $currentStep > 1 ? 'completed' : ($currentStep == 1 ? 'active' : '') }}">
        <div class="circle">1</div>
        <span>Detail Permohonan</span>
    </div>

    <div class="line"></div>

    <div class="step {{ $currentStep > 2 ? 'completed' : ($currentStep == 2 ? 'active' : '') }}">
        <div class="circle">2</div>
        <span>Cek Data Diri & Buku</span>
    </div>

    <!-- <div class="line"></div>

    <div class="step {{ $currentStep == 3 ? 'active' : '' }}">
        <div class="circle">3</div>
        <span>Rangkuman & BAST</span>
    </div> -->
</div>
