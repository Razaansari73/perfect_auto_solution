<!-- Profile Page -->
<div class="max-w-lg mx-auto mt-8 space-y-8">
    <!-- Profile Update Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="post" enctype="multipart/form-data" action="<?= site_url('profile/update') ?>" id="profile-image-form">
            <div class="flex flex-col items-center mb-4">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-4xl font-bold mb-2 overflow-hidden">
                    <?php if (!empty($user['profile_image'])): ?>
                        <img id="profile-image-preview" src="<?= base_url('uploads/profile/'.$user['profile_image']) ?>" alt="Profile" class="w-24 h-24 rounded-full object-cover">
                    <?php else: ?>
                        <span id="profile-initial"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                        <img id="profile-image-preview" src="" alt="Profile" class="w-24 h-24 rounded-full object-cover hidden">
                    <?php endif; ?>
                </div>
                <label class="mt-2">
                    <input type="file" name="profile_image" id="profile-image-input" class="hidden" accept="image/*">
                    <span class="inline-flex items-center px-4 py-2 bg-white border border-blue-500 text-blue-600 rounded cursor-pointer hover:bg-blue-50"><i class="fas fa-camera mr-2"></i> Select Image</span>
                </label>
                <button type="submit" id="upload-image-btn" class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium flex items-center justify-center hidden"><i class="fas fa-upload mr-2"></i> Upload Image</button>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Username</label>
                <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded flex items-center justify-center"><i class="fas fa-save mr-2"></i> Update Profile</button>
        </form>
    </div>
    <!-- Change Password Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="post" action="<?= site_url('profile/change_password') ?>">
            <div class="flex items-center mb-4">
                <i class="fas fa-key text-xl text-gray-500 mr-2"></i>
                <h3 class="text-lg font-bold text-gray-700">Change Password</h3>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Current Password</label>
                <input type="password" name="current_password" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">New Password</label>
                <input type="password" name="new_password" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-medium">Confirm New Password</label>
                <input type="password" name="confirm_password" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 rounded flex items-center justify-center"><i class="fas fa-save mr-2"></i> Change Password</button>
        </form>
    </div>
</div>
<script>
const fileInput = document.getElementById('profile-image-input');
const preview = document.getElementById('profile-image-preview');
const uploadBtn = document.getElementById('upload-image-btn');
const initial = document.getElementById('profile-initial');
fileInput.addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        preview.src = URL.createObjectURL(this.files[0]);
        preview.classList.remove('hidden');
        if (initial) initial.style.display = 'none';
        uploadBtn.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
        if (initial) initial.style.display = '';
        uploadBtn.classList.add('hidden');
    }
});
// Only submit image upload if upload image button is clicked
uploadBtn.addEventListener('click', function(e) {
    // Only submit the form for image upload
    fileInput.form.submit();
});
</script> 