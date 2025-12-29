<x-app-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                        Modifier {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">
                        Mettez à jour les informations de l'étudiant
                    </p>
                </div>
                <a href="{{ route('etudiants.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour
                </a>
            </div>

            <!-- Carte du formulaire -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('etudiants.update', $etudiant) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                            <!-- Colonne gauche : Formulaire -->
                            <div class="lg:col-span-2">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">
                                    <i class="fas fa-user mr-2"></i>Informations de l'étudiant
                                </h3>
                                
                                <div class="space-y-6">
                                    <!-- Numéro Appogé -->
                                    <div>
                                        <label for="appoge" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Numéro Appogé *
                                        </label>
                                        <input id="appoge" 
                                               name="appoge" 
                                               type="text" 
                                               required
                                               value="{{ old('appoge', $etudiant->appoge) }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200 @error('appoge') border-red-500 @enderror"
                                               placeholder="Ex: 123456">
                                        @error('appoge')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Nom -->
                                    <div>
                                        <label for="nom" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Nom *
                                        </label>
                                        <input id="nom" 
                                               name="nom" 
                                               type="text" 
                                               required
                                               value="{{ old('nom', $etudiant->nom) }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200 @error('nom') border-red-500 @enderror"
                                               placeholder="Ex: Dupont">
                                        @error('nom')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Prénom -->
                                    <div>
                                        <label for="prenom" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Prénom *
                                        </label>
                                        <input id="prenom" 
                                               name="prenom" 
                                               type="text" 
                                               required
                                               value="{{ old('prenom', $etudiant->prenom) }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200 @error('prenom') border-red-500 @enderror"
                                               placeholder="Ex: Jean">
                                        @error('prenom')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Email *
                                        </label>
                                        <input id="email" 
                                               name="email" 
                                               type="email" 
                                               required
                                               value="{{ old('email', $etudiant->email) }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200 @error('email') border-red-500 @enderror"
                                               placeholder="Ex: jean.dupont@example.com">
                                        @error('email')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Téléphone -->
                                    <div>
                                        <label for="tel" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Téléphone *
                                        </label>
                                        <input id="tel" 
                                               name="tel" 
                                               type="text" 
                                               required
                                               value="{{ old('tel', $etudiant->tel) }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white transition duration-200 @error('tel') border-red-500 @enderror"
                                               placeholder="Ex: 06 12 34 56 78">
                                        @error('tel')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-4">
                                    <a href="{{ route('etudiants.index') }}" 
                                       class="px-8 py-3 border border-gray-300 dark:border-gray-600 rounded-lg font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200">
                                        Annuler
                                    </a>
                                    <button type="submit" 
                                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 border border-transparent rounded-lg font-medium text-white shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Mettre à jour
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!-- Colonne droite : Photo de profil -->
                            <div class="lg:col-span-2">
                                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">
                                        <i class="fas fa-camera mr-2"></i>Photo de profil
                                    </h3>
                                    
                                    <div class="space-y-8">
                                        <!-- Aperçu de la photo actuelle -->
                                        <div class="flex justify-center">
                                            <div id="photoPreview" class="w-48 h-48 rounded-full border-4 border-gray-200 dark:border-gray-700 overflow-hidden bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                                @if($etudiant->profile_photo)
                                                    <img src="{{ asset('storage/' . $etudiant->profile_photo) }}" 
                                                         class="w-full h-full object-cover" 
                                                         alt="{{ $etudiant->nom }}">
                                                @else
                                                    <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Upload de la photo -->
                                        <div class="space-y-4">
                                            <div class="text-center">
                                                <label for="profile_photo" 
                                                       class="cursor-pointer inline-flex items-center justify-center w-full px-6 py-3 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                                    </svg>
                                                    Changer la photo
                                                </label>
                                                <input id="profile_photo" 
                                                       name="profile_photo" 
                                                       type="file" 
                                                       accept="image/*"
                                                       class="hidden"
                                                       onchange="previewPhoto(event)">
                                            </div>

                                            @if($etudiant->profile_photo)
                                            <div class="flex justify-center">
                                                <button type="button" 
                                                        onclick="clearPhoto()"
                                                        class="px-6 py-2 border border-red-300 dark:border-red-700 rounded-lg text-sm font-medium text-red-700 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                    Supprimer la photo
                                                </button>
                                            </div>
                                            @endif

                                            <!-- Informations sur la nouvelle photo -->
                                            <div id="photoInfo" class="hidden p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    <span class="text-sm text-blue-700 dark:text-blue-300">
                                                        Nouvelle photo : <span id="fileName" class="font-medium"></span>
                                                    </span>
                                                </div>
                                            </div>

                                            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mt-2">
                                                Formats acceptés : JPG, PNG, GIF<br>
                                                Taille maximale : 2MB
                                            </p>

                                            <!-- Photo actuelle -->
                                            @if($etudiant->profile_photo)
                                            <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                                <div class="flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    <span class="text-sm text-green-700 dark:text-green-300">
                                                        Photo actuelle
                                                    </span>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Note -->
            <div class="mt-6 text-sm text-gray-500 dark:text-gray-400 text-center">
                <p>* Champs obligatoires</p>
            </div>

        </div>
    </div>

    <!-- JavaScript pour la prévisualisation de la photo -->
    <script>
        function previewPhoto(event) {
            const input = event.target;
            const preview = document.getElementById('photoPreview');
            const photoInfo = document.getElementById('photoInfo');
            const fileName = document.getElementById('fileName');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Aperçu">`;
                }
                
                reader.readAsDataURL(input.files[0]);
                
                // Afficher les infos de la nouvelle photo
                fileName.textContent = input.files[0].name;
                photoInfo.classList.remove('hidden');
                
                // Changer la bordure pour indiquer qu'une nouvelle photo est sélectionnée
                preview.classList.remove('border-gray-200', 'dark:border-gray-700');
                preview.classList.add('border-blue-300', 'dark:border-blue-500');
            }
        }
        
        function clearPhoto() {
            const input = document.getElementById('profile_photo');
            const preview = document.getElementById('photoPreview');
            const photoInfo = document.getElementById('photoInfo');
            
            input.value = '';
            preview.innerHTML = `
                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>`;
            photoInfo.classList.add('hidden');
            
            // Réinitialiser la bordure
            preview.classList.remove('border-blue-300', 'dark:border-blue-500');
            preview.classList.add('border-gray-200', 'dark:border-gray-700');
        }
    </script>
</x-app-layout>