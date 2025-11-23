@component('mail::message')
# Halo {{ $user->name }},

Terima kasih sudah melamar posisi **{{ $job->title }}** di **{{ $job->company }}**.

Kami telah menerima lamaran kamu dan akan segera memprosesnya.

@component('mail::panel')
**Lowongan:** {{ $job->title }}  
**Perusahaan:** {{ $job->company }}  
**Lokasi:** {{ $job->location }}  
**Status Awal:** {{ $application->status }}
@endcomponent

@component('mail::button', ['url' => url(route('jobs.show', $job))])
Lihat Detail Lowongan
@endcomponent

@component('mail::button', ['url' => asset('storage/'.$application->cv)])
Download CV Kamu
@endcomponent

Salam,  
**JobPortal**
@endcomponent