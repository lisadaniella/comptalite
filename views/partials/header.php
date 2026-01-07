<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Tableau de bord</h2>
    <div class="flex items-center gap-4">
        <!-- <a href="../personnel/add.php" class="bg-[#F3F0FF] text-[#4C1D95] px-4 py-2 rounded hover:bg-[#D8B4FE]">Ajouter un employé</a> -->
        <div class="flex items-center gap-2 bg-[#F3F0FF] px-3 py-2 rounded">
            <span>👤</span>
            <span><?= htmlspecialchars($user['nom']) ?> </span>
        </div>
    </div>
</div>
