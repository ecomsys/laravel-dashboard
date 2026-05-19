@extends('layouts.app')

@section('title', __('My Profile'))

@section('content')
<div class="container mx-auto px-6 max-w-5xl" x-data="profileComponent()">

    @if(!auth()->user()->hasVerifiedEmail())
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
                <x-lucide-alert-triangle class="w-5 h-5 text-yellow-600" />
                <div>
                    <p class="text-yellow-800 font-medium">{{ __('Your email is not verified') }}</p>
                    <p class="text-yellow-700 text-sm">{{ __('Some features may be unavailable') }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-ui.button variant="outline" size="sm" type="submit">
                    <x-lucide-send class="w-4 h-4 mr-1" />
                    {{ __('Send email') }}
                </x-ui.button>
            </form>
        </div>
    </div>
    @endif

    <!-- Двухколоночная сетка -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

     <!-- Левая КОЛОНКА -->
        <div class="flex flex-col gap-6">
            <!-- Аватар + Личные данные -->
            <div class="bg-white rounded-lg shadow-md p-6 flex-1">
                <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-lucide-user class="w-5 h-5 text-gray-500" />
                    {{ __('Profile') }}
                </h2>

                <form method="POST" action="{{ route('profile.update') }}" @submit.prevent="updateProfile($event)" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="file" name="avatar" x-ref="avatarFileInput" class="hidden">

                  
                  <!-- Аватар -->
                <div class="flex justify-between gap-6 mb-6">
                    <div class="relative">
                        <template x-if="avatarPreview || currentAvatar">
                            <img :src="avatarPreview || currentAvatar"
                                alt="Avatar"
                                class="w-24 h-24 rounded-full object-cover border-2 border-gray-200">
                        </template>
                        <template x-if="!avatarPreview && !currentAvatar">
                            <x-avatar name="{{ $user->name }}" size="xl" />
                        </template>

                        <div x-show="uploading"
                            class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                            <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                        </div>
                    </div>

                    <div>
                        <input type="file" x-ref="fileInput" class="hidden" accept="image/*" @change="previewAvatar($event)">
                        <x-ui.button variant="outline" size="sm" type="button" @click="$refs.fileInput.click()">
                            <x-lucide-upload class="w-4 h-4 mr-1" />
                            {{ __('Choose avatar') }}
                        </x-ui.button>
                        <p class="text-xs text-right text-gray-400 mt-1">PNG, JPG, GIF {{ __('up to 2MB') }}</p>
                    </div>
                </div>

                    <!-- Личные данные -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 text-sm font-medium mb-1">{{ __('Name') }}</label>
                        <input type="text" name="name" id="name" x-model="form.name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 text-sm font-medium mb-1">{{ __('Email') }}</label>
        <input type="email" name="email" id="email" x-model="form.email"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                    </div>

                    <x-ui.button variant="default" size="md" type="submit" class="w-full" x-bind:disabled="updatingProfile">
                        <span x-show="!updatingProfile">
                            <x-lucide-save class="w-4 h-4 mr-1 inline" />
                            {{ __('Save changes') }}
                        </span>
                        <span x-show="updatingProfile">
                            <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin inline-block mr-1"></div>
                            {{ __('Saving...') }}
                        </span>
                    </x-ui.button>
                </form>
            </div>
        </div>

        <!-- Правая КОЛОНКА -->
        <div class="flex flex-col gap-6">
            <!-- Безопасность -->
            <div class="flex flex-col justify-between bg-white rounded-lg shadow-md p-6 flex-1">
                <div class="block">
                    <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <x-lucide-shield class="w-5 h-5 text-gray-500" />
                        {{ __('Security') }}
                    </h2>
                    <p class="text-sm text-gray-500 mb-4">{{ __('Change your password to log in to your account') }}</p>
                </div>
                <a href="{{ route('profile.password') }}">
                    <x-ui.button variant="outline" size="md" class="w-full">
                        <x-lucide-key class="w-4 h-4 mr-1" />
                        {{ __('Change password') }}
                    </x-ui.button>
                </a>
            </div>

            <!-- Удаление аккаунта -->
            <div class="flex flex-col justify-between bg-white rounded-lg shadow-md p-6 border border-red-200 flex-1">
                <div class="block">
                    <h2 class="text-lg font-semibold mb-2 flex items-center gap-2 text-red-600">
                        <x-lucide-alert-triangle class="w-5 h-5" />
                        {{ __('Danger zone') }}
                    </h2>
                    <p class="text-sm text-gray-500 mb-4">{{ __('Delete your account permanently. This action is irreversible.') }}</p>
                </div>
                <a href="{{ route('profile.delete') }}" class="inline-block w-full">
                    <x-ui.button variant="destructive" size="sm" class="w-full">
                        <x-lucide-trash-2 class="w-4 h-4 mr-1" />
                        {{ __('Delete account') }}
                    </x-ui.button>
                </a>
            </div>
        </div>



    </div>
</div>

<script>
    function profileComponent() {
        return {
            avatarPreview: null,
            selectedAvatarFile: null,
            currentAvatar: '{{ $user->avatar ?? '' }}',
            updatingProfile: false,
            uploading: false,
            form: {
                name: '{{ $user->name }}',
                email: '{{ $user->email }}'
            },

            previewAvatar(event) {
                const file = event.target.files[0];
                if (!file) return;

                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

                if (!allowedTypes.includes(file.type)) {
                    this.showGlobalToast('{{ __('Unsupported format. Supported: JPEG, PNG, GIF, WEBP, SVG') }}', 'error');
                    event.target.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    this.showGlobalToast('{{ __('File is too large. Maximum size: 2 MB') }}', 'error');
                    event.target.value = '';
                    return;
                }

                this.selectedAvatarFile = file;
                this.uploading = true;

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.avatarPreview = e.target.result;
                };
                reader.readAsDataURL(file);

                this.showGlobalToast('{{ __('Avatar selected. Click "Save changes"') }}', 'success');

                setTimeout(() => {
                    this.uploading = false;
                }, 500);
            },

            showGlobalToast(message, type = 'success') {
                if (window.toastFunction) {
                    window.toastFunction(message, type);
                }
            },

            updateProfile(event) {
                this.updatingProfile = true;
                const formData = new FormData(event.target);

                if (this.selectedAvatarFile) {
                    formData.set('avatar', this.selectedAvatarFile);
                }

                fetch('{{ route("profile.update") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => Promise.reject(err));
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        this.form.name = data.user.name;
                        this.form.email = data.user.email;

                        if (data.avatar) {
                            this.currentAvatar = data.avatar + '?t=' + Date.now();
                            this.avatarPreview = null;
                            this.selectedAvatarFile = null;
                        }

                        this.showGlobalToast('{{ __('Profile updated successfully!') }}', 'success');

                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        let errorMessage = '{{ __('Update error') }}';
                        if (data.errors) {
                            errorMessage = Object.values(data.errors).flat().join(', ');
                        }
                        this.showGlobalToast(errorMessage, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.showGlobalToast('{{ __('Error updating profile') }}', 'error');
                })
                .finally(() => {
                    this.updatingProfile = false;
                });
            }
        }
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('profileComponent', profileComponent);
    });
</script>
@endsection