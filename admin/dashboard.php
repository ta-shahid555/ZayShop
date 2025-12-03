<!DOCTYPE html>
<html lang="en">
  <head>
    <?php include 'includes/head-links.php'; ?>
  </head>
  <body class="bg-gray-100 flex">
    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class=" mainContent flex-1 overflow-y-auto">
        <nav class="app-header navbar navbar-expand bg-body">
          <?php include 'includes/navbar.php'; ?>
        </nav>
        
        <main class="p-6">
            <h2 class="text-success  fw-bold mb-4" style="font-size: 30px !important;">Dashboard Overview</h2>
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="dashboard-card bg-white p-6 stat-card border-3 zay-blue">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500">Total Revenue</p>
                            <h3 class="text-2xl font-bold">$24,582</h3>
                            <p class="text-sm text-green-500 flex items-center mt-1">
                                <i class="fas fa-arrow-up mr-1"></i> 12.5%
                            </p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-dollar-sign zay-blue text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card bg-white p-6 stat-card border-3 zay-green">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500">Total Orders</p>
                            <h3 class="text-2xl font-bold">1,258</h3>
                            <p class="text-sm text-green-500 flex items-center mt-1">
                                <i class="fas fa-arrow-up mr-1"></i> 8.2%
                            </p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-shopping-cart zay-green text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card bg-white p-6 stat-card border-3 zay-orange">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500">Total Products</p>
                            <h3 class="text-2xl font-bold">586</h3>
                            <p class="text-sm text-green-500 flex items-center mt-1">
                                <i class="fas fa-arrow-up mr-1"></i> 5.3%
                            </p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-box zay-orange text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card bg-white p-6 stat-card border-3 zay-red">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500">New Customers</p>
                            <h3 class="text-2xl font-bold">324</h3>
                            <p class="text-sm text-red-500 flex items-center mt-1">
                                <i class="fas fa-arrow-down mr-1"></i> 3.1%
                            </p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-lg">
                            <i class="fas fa-users zay-red text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="dashboard-card bg-white p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-semibold">Revenue Overview</h3>
                        <select class="border rounded-lg px-3 py-1 text-sm">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>Last 90 Days</option>
                        </select>
                    </div>
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
                
                <div class="dashboard-card bg-white p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-semibold">Sales by Category</h3>
                        <select class="border rounded-lg px-3 py-1 text-sm">
                            <option>This Month</option>
                            <option>Last Month</option>
                            <option>Last Quarter</option>
                        </select>
                    </div>
                    <canvas id="categoryChart" height="250"></canvas>
                </div>
            </div>

            <!-- Recent Orders & Top Selling Products -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="dashboard-card bg-white p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-semibold">Recent Orders</h3>
                        <a href="#" class="text-sm text-zay-blue">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-sm text-gray-500 border-b">
                                    <th class="pb-3">Order ID</th>
                                    <th class="pb-3">Customer</th>
                                    <th class="pb-3">Date</th>
                                    <th class="pb-3">Amount</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-sm border-b hover:bg-gray-50">
                                    <td class="py-3">#ORD-2589</td>
                                    <td class="py-3">John Smith</td>
                                    <td class="py-3">12 Nov 2023</td>
                                    <td class="py-3">$125.99</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Delivered</span></td>
                                </tr>
                                <tr class="text-sm border-b hover:bg-gray-50">
                                    <td class="py-3">#ORD-2588</td>
                                    <td class="py-3">Emma Johnson</td>
                                    <td class="py-3">12 Nov 2023</td>
                                    <td class="py-3">$89.50</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Shipped</span></td>
                                </tr>
                                <tr class="text-sm border-b hover:bg-gray-50">
                                    <td class="py-3">#ORD-2587</td>
                                    <td class="py-3">Michael Brown</td>
                                    <td class="py-3">11 Nov 2023</td>
                                    <td class="py-3">$215.75</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Processing</span></td>
                                </tr>
                                <tr class="text-sm border-b hover:bg-gray-50">
                                    <td class="py-3">#ORD-2586</td>
                                    <td class="py-3">Sarah Wilson</td>
                                    <td class="py-3">11 Nov 2023</td>
                                    <td class="py-3">$52.99</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Delivered</span></td>
                                </tr>
                                <tr class="text-sm hover:bg-gray-50">
                                    <td class="py-3">#ORD-2585</td>
                                    <td class="py-3">Robert Davis</td>
                                    <td class="py-3">10 Nov 2023</td>
                                    <td class="py-3">$179.99</td>
                                    <td class="py-3"><span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Canceled</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="dashboard-card bg-white p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-semibold">Top Selling Products</h3>
                        <a href="#" class="text-sm text-zay-blue">View All</a>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <img class="h-14 w-14 rounded-lg object-cover" src="https://placeholder-image-service.onrender.com/image/100x100?prompt=wireless%20headphones&id=2" alt="Wireless headphones product image">
                            <div class="ml-4 flex-1">
                                <p class="font-medium">Wireless Headphones</p>
                                <p class="text-sm text-gray-500">Electronics</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">$89.99</p>
                                <p class="text-sm text-green-500">128 sold</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <img class="h-14 w-14 rounded-lg object-cover" src="https://placeholder-image-service.onrender.com/image/100x100?prompt=smart%20watch&id=3" alt="Smart watch product image">
                            <div class="ml-4 flex-1">
                                <p class="font-medium">Smart Watch</p>
                                <p class="text-sm text-gray-500">Electronics</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">$199.99</p>
                                <p class="text-sm text-green-500">95 sold</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <img class="h-14 w-14 rounded-lg object-cover" src="https://placeholder-image-service.onrender.com/image/100x100?prompt=running%20shoes&id=4" alt="Running shoes product image">
                            <div class="ml-4 flex-1">
                                <p class="font-medium">Running Shoes</p>
                                <p class="text-sm text-gray-500">Sportswear</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">$79.99</p>
                                <p class="text-sm text-green-500">87 sold</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <img class="h-14 w-14 rounded-lg object-cover" src="https://placeholder-image-service.onrender.com/image/100x100?prompt=backpack&id=5" alt="Backpack product image">
                            <div class="ml-4 flex-1">
                                <p class="font-medium">Travel Backpack</p>
                                <p class="text-sm text-gray-500">Accessories</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">$49.99</p>
                                <p class="text-sm text-green-500">76 sold</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <img class="h-14 w-14 rounded-lg object-cover" src="https://placeholder-image-service.onrender.com/image/100x100?prompt=coffee%20maker&id=6" alt="Coffee maker product image">
                            <div class="ml-4 flex-1">
                                <p class="font-medium">Coffee Maker</p>
                                <p class="text-sm text-gray-500">Home Appliances</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">$129.99</p>
                                <p class="text-sm text-green-500">64 sold</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="dashboard-card bg-white p-6 mb-8">
                <h3 class="font-semibold mb-6">Recent Activities</h3>
                <div class="space-y-4">
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-plus text-zay-blue"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">New product added</p>
                            <p class="text-sm text-gray-500">Wireless Earbuds was added to Electronics category</p>
                            <p class="text-xs text-gray-400">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check text-zay-green"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">Order completed</p>
                            <p class="text-sm text-gray-500">Order #ORD-2582 has been delivered successfully</p>
                            <p class="text-xs text-gray-400">5 hours ago</p>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-user text-zay-orange"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">New customer registered</p>
                            <p class="text-sm text-gray-500">Jennifer Lopez created a new account</p>
                            <p class="text-xs text-gray-400">Yesterday</p>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                <i class="fas fa-tag text-purple-500"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">Category updated</p>
                            <p class="text-sm text-gray-500">Home Appliances category details were modified</p>
                            <p class="text-xs text-gray-400">2 days ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer">
            <?php include 'includes/footer.php'; ?>
        </footer>
    </div>
    
    <?php include 'includes/foot-links.php'; ?>
  </body>
</html>