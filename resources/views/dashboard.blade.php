<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Offres
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-2 text-right">
                        <x-primary-link href="{{ route('offers.create') }}">Ajouter</x-primary-link>
                    </div>
                    <!-- Filter form -->
                    <form method="GET" action="{{ route('dashboard') }}" class="mb-4">
                        <div class="flex gap-3 flex-row sm:items-end">
                            <div class="flex-1">
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom</label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ request('name') }}"
                                    placeholder="Chercher par nom..."
                                    class="mt-1 block w-full px-3 py-2 rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </div>
                            <div class="flex-1">
                                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    value="{{ request('slug') }}"
                                    placeholder="Chercher par slug..."
                                    class="mt-1 block w-full px-3 py-2 rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </div>
                            <div class="pt-4">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                    Filtrer
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="state" value="{{ request('state') }}">
                    </form>

                    <div class="flex h-8">
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                            <x-nav-link :href="route('dashboard')" :active="request('state') == null">
                                Tous
                            </x-nav-link>
                        </div>
                        @foreach(\App\Domain\Offer\OfferState::cases() as $state)
                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <x-nav-link :href="route('dashboard', ['state' => $state->value])" :active="request('state') == $state->value">
                                    {{ $state->label() }}
                                </x-nav-link>
                            </div>
                        @endforeach
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 w-full">
                            <thead class="border-b border-gray-200 dark:border-gray-700">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nom</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Slug</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">État</th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($offers as $offer)
                                    <tr>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                            <a href="{{ route('offers.show', $offer) }}">{{ $offer->id }}</a>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <img src="{{ asset($offer->image) }}" alt="Image of {{ $offer->name }}" class="h-12 w-12 object-cover rounded-md border border-gray-200 dark:border-gray-700" loading="lazy">
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900 dark:text-gray-100">
                                            <a href="{{ route('offers.show', $offer) }}">{{ $offer->name }}</a>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $offer->slug }}</td>
                                        <td class="px-4 py-3 text-gray-700 dark:text-gray-300 max-w-md">
                                            <div class="line-clamp-2">{{ $offer->description }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @php
                                                $state = \App\Domain\Offer\OfferState::from($offer->state);
                                                $colors = [
                                                    'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                                    'published' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                    'hidden' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                                ];
                                                $icons = [
                                                    'draft' => '✏️',
                                                    'published' => '✓',
                                                    'hidden' => '👁️‍🗨️',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $colors[$state->value] }}">
                                                <span>{{ $icons[$state->value] }}</span>
                                                {{ $state->label() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <x-primary-link href="{{ route('offers.edit', $offer) }}">Modifier</x-primary-link>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $offers->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
