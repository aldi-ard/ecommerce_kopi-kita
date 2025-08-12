
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile | Edit Profile & Address</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .active-tab {
            border-bottom: 3px solid #3b82f6;
            color: #3b82f6;
            font-weight: 600;
        }
        .form-input:focus {
            box-shadow: 0 0 0 2px #bfdbfe;
        }
        .address-card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto p-4 sm:p-6">
        <!-- Header -->
        <div class="text-center mb-8">
            <img src="https://placehold.co/100x100" alt="Circular user profile photo placeholder with a white background and gray silhouette of a person" class="w-24 h-24 rounded-full mx-auto object-cover border-2 border-gray-200">
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Edit Your Profile</h1>
            <p class="text-gray-600">Update your personal information and manage addresses</p>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-200 mb-6">
            <button id="profile-tab" class="py-2 px-4 font-medium text-gray-600 hover:text-blue-500 active-tab">Profile</button>
            <button id="address-tab" class="py-2 px-4 font-medium text-gray-600 hover:text-blue-500">Address</button>
        </div>

        <!-- Profile Form (initially visible) -->
        <div id="profile-form" class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Personal Information</h2>
            <form id="profile-update-form">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="first-name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                        <input type="text" id="first-name" name="first-name" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                    </div>
                    <div>
                        <label for="last-name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                        <input type="text" id="last-name" name="last-name" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Profile Picture</label>
                    <div class="flex items-center">
                        <img src="https://placehold.co/64x64" alt="Current user profile photo placeholder" class="w-16 h-16 rounded-md object-cover mr-4 border border-gray-200">
                        <div>
                            <label for="profile-picture" class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 text-sm font-medium rounded-md transition duration-150">
                                Change Photo
                            </label>
                            <input type="file" id="profile-picture" name="profile-picture" class="hidden" accept="image/*">
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG up to 2MB</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="button" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 mr-3 transition duration-150">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Address Form (initially hidden) -->
        <div id="address-form" class="bg-white rounded-lg shadow-sm p-6 mb-6 hidden">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Your Addresses</h2>
                <button id="add-address-btn" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition duration-150">+ Add New Address</button>
            </div>

            <!-- Existing Addresses -->
            <div class="space-y-4 mb-8">
                <div class="address-card bg-gray-50 border border-gray-200 rounded-lg p-4 relative">
                    <div class="flex justify-between">
                        <h3 class="font-medium text-gray-800">Home</h3>
                        <div class="flex space-x-3">
                            <button class="text-blue-600 text-sm hover:text-blue-800 transition duration-150">Edit</button>
                            <button class="text-red-600 text-sm hover:text-red-800 transition duration-150">Delete</button>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mt-1">John Doe</p>
                    <p class="text-gray-600 text-sm">123 Main Street, Apt 4B</p>
                    <p class="text-gray-600 text-sm">New York, NY 10001</p>
                    <p class="text-gray-600 text-sm">United States</p>
                    <p class="text-gray-600 text-sm">Phone: (123) 456-7890</p>
                    <div class="flex items-center mt-2">
                        <input type="radio" id="default-address" name="default-address" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                        <label for="default-address" class="ml-2 text-sm text-gray-700">Set as default shipping address</label>
                    </div>
                </div>
            </div>

            <!-- Add New Address Form (initially hidden) -->
            <div id="new-address-form" class="bg-white border border-gray-200 rounded-lg p-6 hidden">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Add New Address</h3>
                <form id="address-create-form">
                    <div class="mb-4">
                        <label for="address-label" class="block text-sm font-medium text-gray-700 mb-1">Address Label</label>
                        <select id="address-label" name="address-label" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                            <option value="home">Home</option>
                            <option value="work">Work</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="first-name-address" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" id="first-name-address" name="first-name-address" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="last-name-address" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" id="last-name-address" name="last-name-address" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="phone-address" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" id="phone-address" name="phone-address" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="address-1" class="block text-sm font-medium text-gray-700 mb-1">Address Line 1</label>
                        <input type="text" id="address-1" name="address-1" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="address-2" class="block text-sm font-medium text-gray-700 mb-1">Address Line 2 (Optional)</label>
                        <input type="text" id="address-2" name="address-2" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" id="city" name="city" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                            <input type="text" id="state" name="state" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="zip-code" class="block text-sm font-medium text-gray-700 mb-1">ZIP/Postal Code</label>
                            <input type="text" id="zip-code" name="zip-code" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                        <select id="country" name="country" class="form-input w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-blue-500" required>
                            <option value="">Select Country</option>
                            <option value="US">United States</option>
                            <option value="ID">Indonesia</option>
                            <option value="MY">Malaysia</option>
                            <option value="SG">Singapore</option>
                        </select>
                    </div>

                    <div class="flex items-center mb-6">
                        <input type="checkbox" id="set-default" name="set-default" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="set-default" class="ml-2 text-sm text-gray-700">Set as default shipping address</label>
                    </div>

                    <div class="flex justify-end">
                        <button type="button" id="cancel-address-btn" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 mr-3 transition duration-150">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching functionality
            const profileTab = document.getElementById('profile-tab');
            const addressTab = document.getElementById('address-tab');
            const profileForm = document.getElementById('profile-form');
            const addressForm = document.getElementById('address-form');

            profileTab.addEventListener('click', function() {
                profileForm.classList.remove('hidden');
                addressForm.classList.add('hidden');
                profileTab.classList.add('active-tab');
                addressTab.classList.remove('active-tab');
            });

            addressTab.addEventListener('click', function() {
                profileForm.classList.add('hidden');
                addressForm.classList.remove('hidden');
                profileTab.classList.remove('active-tab');
                addressTab.classList.add('active-tab');
                document.getElementById('new-address-form').classList.add('hidden');
            });

            // Address form toggling
            const addAddressBtn = document.getElementById('add-address-btn');
            const newAddressForm = document.getElementById('new-address-form');
            const cancelAddressBtn = document.getElementById('cancel-address-btn');

            addAddressBtn.addEventListener('click', function() {
                newAddressForm.classList.remove('hidden');
                addAddressBtn.classList.add('hidden');
            });

            cancelAddressBtn.addEventListener('click', function() {
                newAddressForm.classList.add('hidden');
                addAddressBtn.classList.remove('hidden');
                document.getElementById('address-create-form').reset();
            });

            // Form submission handling
            document.getElementById('profile-update-form').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Profile updated successfully!');
                // In a real app, you would send the form data to the server here
            });

            document.getElementById('address-create-form').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Address added successfully!');
                this.reset();
                newAddressForm.classList.add('hidden');
                addAddressBtn.classList.remove('hidden');
                // In a real app, you would send the form data to the server here
            });
        });
    </script>
</body>
</html>
