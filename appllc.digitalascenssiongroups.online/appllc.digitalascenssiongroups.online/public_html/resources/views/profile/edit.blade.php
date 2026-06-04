<x-app-layout>
<div class="min-h-screen py-10 px-4">
<div class="max-w-[800px] mx-auto space-y-5">

    {{-- Flash --}}
    @if(session('success'))
        <div class="bg-green-900/30 border border-green-700/50 rounded-xl p-4 text-green-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- HERO --}}
    <div class="bg-[#1a2235] border border-slate-700/50 rounded-xl px-8 py-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-full bg-slate-600 flex items-center justify-center text-lg font-bold text-white shrink-0">
                {{ strtoupper(substr($profile?->first_name ?? $user->name, 0, 1)) }}{{ strtoupper(substr($profile?->last_name ?? '', 0, 1)) }}
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-white tracking-wide leading-tight uppercase">
                    {{ $user->display_name }}
                </h1>
                <p class="text-xs text-gray-400 mt-0.5">View and manage your profile information</p>
            </div>
        </div>
        <button onclick="toggleEdit()" id="edit-btn"
                class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-black text-xs font-bold px-4 py-2 rounded-lg transition-colors shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit Profile
        </button>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" id="profile-form">
        @csrf @method('PATCH')

        {{-- PERSONAL INFORMATION --}}
        <div class="bg-[#1a2235] border border-slate-700/50 rounded-xl px-8 py-6">
            <h2 class="text-sm font-semibold text-white mb-6">Personal Information</h2>

            <div class="grid grid-cols-3 gap-x-6 gap-y-5">
                @php
                    $fields = [
                        ['first_name',  'First Name',            strtoupper($profile?->first_name  ?? ''), 'blue'],
                        ['middle_name', 'Middle Name',           strtoupper($profile?->middle_name ?? ''), 'blue'],
                        ['last_name',   'Last Name',             strtoupper($profile?->last_name   ?? ''), 'blue'],
                        ['suffix',      'Suffix',                $profile?->suffix                 ?? '', 'white'],
                        ['dob',         'Date of Birth',         $profile?->dob ? $profile->dob->format('n/j/Y') : '', 'white'],
                        ['email',       'Email',                 $user->email,                             'white'],
                        ['country_code','Country Code',          $profile?->country_code           ?? '', 'white'],
                        ['phone',       'Phone Number',          $profile?->phone                  ?? '', 'white'],
                        ['ssn',         'Social Security Number',$profile?->ssn ? '—' : '-',              'white'],
                        ['citizenship', 'Citizenship',           $profile?->citizenship            ?? '', 'muted'],
                        ['nationality', 'Nationality',           $profile?->nationality            ?? '', 'muted'],
                    ];
                @endphp

                @foreach($fields as [$fname, $flabel, $fvalue, $fcolor])
                <div>
                    <p class="text-[10px] font-semibold text-gray-500 mb-1">{{ $flabel }}</p>
                    @if($fcolor === 'blue')
                        <p class="text-xs text-[#4da6d4] font-medium view-field">{{ $fvalue ?: '-' }}</p>
                    @elseif($fcolor === 'muted')
                        <p class="text-xs {{ $fvalue ? 'text-white' : 'text-gray-600 italic' }} view-field">{{ $fvalue ?: 'Not provided' }}</p>
                    @else
                        <p class="text-xs text-white view-field">{{ $fvalue ?: '-' }}</p>
                    @endif

                    @if($fname === 'dob')
                        <input type="date" name="{{ $fname }}" value="{{ old($fname, $profile?->dob?->format('Y-m-d')) }}"
                               class="edit-field hidden w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#0088cc]">
                    @elseif($fname === 'email')
                        <input type="email" name="{{ $fname }}" value="{{ old($fname, $user->email) }}"
                               class="edit-field hidden w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#0088cc]">
                    @elseif($fname === 'ssn')
                        <input type="text" name="{{ $fname }}" value="{{ old($fname, $profile?->ssn ?? '') }}"
                               class="edit-field hidden w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#0088cc]">
                    @else
                        <input type="text" name="{{ $fname }}" value="{{ old($fname, $profile?->$fname ?? '') }}"
                               class="edit-field hidden w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#0088cc]">
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <br>

        {{-- ADDRESS INFORMATION --}}
        <div class="bg-[#1a2235] border border-slate-700/50 rounded-xl px-8 py-6">
            <h2 class="text-sm font-semibold text-white mb-6">Address Information</h2>

            <div class="grid grid-cols-3 gap-x-6 gap-y-5">
                @php
                    $addressFields = [
                        ['address',     'Street Address'],
                        ['address2',    'Street Address Line 2'],
                        ['city',        'City'],
                        ['state',       'State'],
                        ['postal_code', 'Postal Code'],
                        ['county',      'County'],
                        ['country',     'Country'],
                    ];
                @endphp

                @foreach($addressFields as [$aname, $alabel])
                <div>
                    <p class="text-[10px] font-semibold text-gray-500 mb-1">{{ $alabel }}</p>
                    <p class="text-xs text-white view-field">{{ $profile?->$aname ?: '-' }}</p>
                    <input type="text" name="{{ $aname }}" value="{{ old($aname, $profile?->$aname) }}"
                           class="edit-field hidden w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#0088cc]">
                </div>
                @endforeach
            </div>
        </div>

        {{-- Save bar --}}
        <div id="save-bar" class="hidden flex gap-3 justify-end">
            <button type="button" onclick="toggleEdit()" class="px-5 py-2 text-sm font-semibold text-gray-300 border border-slate-700 rounded-lg hover:bg-slate-800 transition-colors">Cancel</button>
            <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#0088cc] hover:bg-[#0099e6] rounded-lg transition-colors">Save Changes</button>
        </div>
    </form>

    {{-- UPLOAD PROFILE DOCUMENT --}}
    <div class="bg-[#1a2235] border border-slate-700/50 rounded-xl px-8 py-6">
        <div class="flex items-center gap-2 mb-4">
            <svg class="w-5 h-5 text-[#0088cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <h2 class="text-sm font-semibold text-white">Upload Profile Document</h2>
        </div>

        <p class="text-xs text-gray-400 mb-1">Upload Government ID, Passport, Driver's License, Proof of Address, or W9.</p>
        <p class="text-[11px] text-gray-600 mb-5">Accepted File Types: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WebP, Max 10MB.</p>

        <form method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="flex items-center gap-3 flex-wrap">
                {{-- Choose File --}}
                <label class="inline-flex items-center gap-2 cursor-pointer bg-yellow-500 hover:bg-yellow-400 text-black text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    Choose File
                    <input type="file" name="document" class="hidden" onchange="document.getElementById('doc-name').textContent = this.files[0]?.name || 'No file chosen'">
                </label>
                <span id="doc-name" class="text-xs text-gray-500">No file chosen</span>

                <div class="flex-1"></div>

                <select name="document_type" class="bg-[#0d1117] border border-slate-700 text-gray-300 text-xs rounded-lg px-4 py-2 focus:ring-1 focus:ring-[#0088cc] min-w-[150px]">
                    <option value="">Select File Type</option>
                    <option value="government_id">Government ID</option>
                    <option value="passport">Passport</option>
                    <option value="drivers_license">Driver's License</option>
                    <option value="proof_of_address">Proof of Address</option>
                    <option value="w9">W9</option>
                    <option value="other">Other</option>
                </select>

                <button type="submit" class="px-5 py-2 bg-[#0d1117] border border-slate-700 hover:border-slate-500 text-white text-xs font-semibold rounded-lg transition-colors">
                    Upload
                </button>
            </div>
        </form>

        {{-- Uploaded Documents --}}
        <div class="mt-6">
            <h3 class="text-xs font-semibold text-white mb-2">Uploaded Documents</h3>
            @if($user->documents->isEmpty())
                <p class="text-xs">
                    No documents uploaded <a href="#" class="text-[#4da6d4] underline">yet</a>.
                </p>
            @else
                <div class="space-y-2 mt-3">
                    @foreach($user->documents as $doc)
                        <div class="flex items-center justify-between bg-[#0d1117] border border-slate-800 rounded-lg px-4 py-3">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#0088cc] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <div>
                                    <p class="text-xs font-semibold text-white">{{ $doc->title }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $doc->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('documents.download', $doc) }}" class="text-xs font-semibold text-[#4da6d4] hover:underline">Download</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
</div>

<script>
function toggleEdit() {
    const isEditing = !document.querySelector('.edit-field').classList.contains('hidden');
    document.querySelectorAll('.view-field').forEach(el => el.classList.toggle('hidden', !isEditing));
    document.querySelectorAll('.edit-field').forEach(el => el.classList.toggle('hidden', isEditing));
    document.getElementById('save-bar').classList.toggle('hidden', isEditing);
    document.getElementById('edit-btn').innerHTML = isEditing
        ? '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit Profile'
        : '✕ Cancel';
}
</script>
</x-app-layout>
