<?php
include("database.php")
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice E-commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 p-6">

    <div class="max-w-5xl mx-auto space-y-8">

        <!-- En-tête et navigation simple -->
        <header class="bg-white p-4 rounded border flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-bold">Backoffice E-commerce</h1>
            <nav class="flex gap-4 text-sm font-medium text-blue-600">
                <a href="#categories" class="hover:underline">Catégories</a>
                <a href="#tags" class="hover:underline">Tags</a>
                <a href="#produits" class="hover:underline">Produits</a>
            </nav>
        </header>

        <!-- 1. GESTION DES CATÉGORIES -->
        <section id="categories" class="bg-white p-6 rounded border space-y-4">
            <h2 class="text-lg font-semibold border-b pb-2">Gestion des catégories</h2>

            <!-- Message de confirmation (statique) -->
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded text-sm">
                Le nom et description de la catégorie est obligatoire.
            </div>

            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded text-sm">
                Catégorie ajoutée avec succès.
            </div>

            <!-- Formulaire -->
            <form class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nom de la catégorie </label>
                        <input type="text" required placeholder="Ex: Électronique" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <input type="text" placeholder="Brève description" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                    Enregistrer la catégorie
                </button>
            </form>

            <!-- Tableau -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-2 border-r">ID</th>
                            <th class="p-2 border-r">Nom</th>
                            <th class="p-2 border-r">Description</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="p-2 border-r">1</td>
                            <td class="p-2 border-r font-medium">Électronique</td>
                            <td class="p-2 border-r">Téléphones, ordinateurs et accessoires</td>
                            <td class="p-2 space-x-2">
                                <button class="text-blue-600 hover:underline">Modifier</button>
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-2 border-r">2</td>
                            <td class="p-2 border-r font-medium">Vêtements</td>
                            <td class="p-2 border-r">Mode homme et femme</td>
                            <td class="p-2 space-x-2">
                                <button class="text-blue-600 hover:underline">Modifier</button>
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 2. GESTION DES TAGS -->
        <section id="tags" class="bg-white p-6 rounded border space-y-4">
            <h2 class="text-lg font-semibold border-b pb-2">Gestion des tags</h2>

            <!-- Message d'erreur (statique) -->
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded text-sm">
                Erreur : Le nom du tag est obligatoire.
            </div>

            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded text-sm">
                Tag ajoutée avec succès.
            </div>

            <!-- Formulaire -->
            <form class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium mb-1">Nom du tag *</label>
                    <input type="text" required placeholder="Ex: Nouveau, Promo" class="w-full border rounded px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                    Enregistrer le tag
                </button>
            </form>

            <!-- Tableau -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-2 border-r">ID</th>
                            <th class="p-2 border-r">Nom</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="p-2 border-r">1</td>
                            <td class="p-2 border-r"><span class="bg-gray-200 px-2 py-0.5 rounded text-xs">Nouveau</span></td>
                            <td class="p-2 space-x-2">
                                <button class="text-blue-600 hover:underline">Modifier</button>
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-2 border-r">2</td>
                            <td class="p-2 border-r"><span class="bg-gray-200 px-2 py-0.5 rounded text-xs">Promo</span></td>
                            <td class="p-2 space-x-2">
                                <button class="text-blue-600 hover:underline">Modifier</button>
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 3. GESTION DES PRODUITS -->
        <section id="produits" class="bg-white p-6 rounded border space-y-4">
            <h2 class="text-lg font-semibold border-b pb-2">Gestion des produits</h2>

            <!-- Formulaire avec association Catégorie + Tags -->
            <form class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nom du produit *</label>
                        <input type="text" required placeholder="Ex: Casque Bluetooth" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Prix (MAD) *</label>
                        <input type="number" step="0.01" min="0" required placeholder="0.00" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Stock *</label>
                        <input type="number" min="0" required placeholder="0" class="w-full border rounded px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Catégorie *</label>
                        <select required class="w-full border rounded px-3 py-2 text-sm bg-white">
                            <option value="">-- Choisir une catégorie --</option>
                            <option value="1">Électronique</option>
                            <option value="2">Vêtements</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tags</label>
                        <div class="flex flex-wrap gap-4 py-2 text-sm">
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="tags[]" value="1"> Nouveau
                            </label>
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="tags[]" value="2"> Promo
                            </label>
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="tags[]" value="3"> Populaire
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea rows="2" placeholder="Description du produit..." class="w-full border rounded px-3 py-2 text-sm"></textarea>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                    Enregistrer le produit
                </button>
            </form>

            <!-- Tableau -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-2 border-r">ID</th>
                            <th class="p-2 border-r">Produit</th>
                            <th class="p-2 border-r">Catégorie</th>
                            <th class="p-2 border-r">Tags</th>
                            <th class="p-2 border-r">Prix</th>
                            <th class="p-2 border-r">Stock</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="p-2 border-r">1</td>
                            <td class="p-2 border-r font-medium">Casque Bluetooth</td>
                            <td class="p-2 border-r">Électronique</td>
                            <td class="p-2 border-r space-x-1">
                                <span class="bg-gray-200 px-2 py-0.5 rounded text-xs">Nouveau</span>
                                <span class="bg-gray-200 px-2 py-0.5 rounded text-xs">Promo</span>
                            </td>
                            <td class="p-2 border-r">450.00 MAD</td>
                            <td class="p-2 border-r">15</td>
                            <td class="p-2 space-x-2">
                                <button class="text-blue-600 hover:underline">Modifier</button>
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </div>

</body>

</html>