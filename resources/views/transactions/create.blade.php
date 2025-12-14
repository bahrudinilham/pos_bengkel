<x-app-layout>
    @section('title', 'Transaksi Baru')

    <div class="py-4" x-data="posApp()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-4 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Transaksi Baru</h1>
                <span class="text-sm text-gray-500">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>

            <form action="{{ route('transactions.store') }}" method="POST" id="posForm">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Customer & Items -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Customer & Vehicle Selection -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Customer Select -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
                                    <select name="customer_id" x-model="customerId" @change="loadVehicles()" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }} {{ $customer->phone ? '('.$customer->phone.')' : '' }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" @click="showNewCustomerModal = true" class="mt-2 text-sm text-blue-600 hover:text-blue-800">
                                        + Tambah Pelanggan Baru
                                    </button>
                                </div>

                                <!-- Vehicle Select -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kendaraan</label>
                                    <select name="vehicle_id" x-model="vehicleId" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" :disabled="!customerId">
                                        <option value="">-- Pilih Kendaraan --</option>
                                        <template x-for="vehicle in vehicles" :key="vehicle.id">
                                            <option :value="vehicle.id" x-text="`${vehicle.license_plate} - ${vehicle.brand} ${vehicle.model}`"></option>
                                        </template>
                                    </select>
                                    <button type="button" @click="showNewVehicleModal = true" class="mt-2 text-sm text-blue-600 hover:text-blue-800" :class="{'opacity-50 cursor-not-allowed': !customerId}" :disabled="!customerId">
                                        + Tambah Kendaraan Baru
                                    </button>
                                </div>
                            </div>

                            <!-- Mechanic Selection -->
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Mekanik</label>
                                <select name="mechanic_id" x-model="mechanicId" class="w-full md:w-1/2 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Pilih Mekanik --</option>
                                    @foreach($mechanics as $mechanic)
                                        <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Add Items Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Tambah Item</h2>
                            
                            <!-- Tabs -->
                            <div class="flex space-x-4 border-b border-gray-200 mb-4">
                                <button type="button" @click="activeTab = 'products'" :class="activeTab === 'products' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 px-1 border-b-2 font-medium text-sm">
                                    Sparepart
                                </button>
                                <button type="button" @click="activeTab = 'services'" :class="activeTab === 'services' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 px-1 border-b-2 font-medium text-sm">
                                    Jasa / Layanan
                                </button>
                            </div>

                            <!-- Product Selection -->
                            <div x-show="activeTab === 'products'" class="space-y-3">
                                <input type="text" x-model="productSearch" placeholder="Cari produk..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 max-h-64 overflow-y-auto">
                                    @foreach($products as $product)
                                        <button type="button" 
                                            @click="addItem('product', {{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->sell_price }}, {{ $product->stock_quantity }})"
                                            x-show="'{{ strtolower($product->name) }}'.includes(productSearch.toLowerCase()) || '{{ strtolower($product->sku) }}'.includes(productSearch.toLowerCase())"
                                            class="p-3 text-left rounded-lg border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-colors {{ $product->stock_quantity <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                                            <p class="font-medium text-gray-900 text-sm truncate">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-sm font-semibold text-blue-600">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span>
                                                <span class="text-xs {{ $product->stock_quantity <= $product->min_stock ? 'text-red-500' : 'text-gray-400' }}">Stok: {{ $product->stock_quantity }}</span>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Service Selection -->
                            <div x-show="activeTab === 'services'" class="space-y-3">
                                <input type="text" x-model="serviceSearch" placeholder="Cari jasa..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 max-h-64 overflow-y-auto">
                                    @foreach($services as $service)
                                        <button type="button"
                                            @click="addItem('service', {{ $service->id }}, '{{ addslashes($service->name) }}', {{ $service->price }}, 999)"
                                            x-show="'{{ strtolower($service->name) }}'.includes(serviceSearch.toLowerCase())"
                                            class="p-3 text-left rounded-lg border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-colors">
                                            <p class="font-medium text-gray-900 text-sm truncate">{{ $service->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $service->category->name }}</p>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-sm font-semibold text-blue-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                                @if($service->estimated_duration)
                                                    <span class="text-xs text-gray-400">{{ $service->formatted_duration }}</span>
                                                @endif
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Keranjang</h2>
                            
                            <div x-show="items.length === 0" class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="mt-2">Keranjang kosong</p>
                                <p class="text-sm">Pilih produk atau jasa di atas</p>
                            </div>

                            <div class="space-y-3">
                                <template x-for="(item, index) in items" :key="index">
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <span :class="item.type === 'product' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700'" class="px-2 py-0.5 rounded text-xs font-medium mr-2" x-text="item.type === 'product' ? 'Produk' : 'Jasa'"></span>
                                                <p class="font-medium text-gray-900" x-text="item.name"></p>
                                            </div>
                                            <p class="text-sm text-gray-500">Rp <span x-text="formatNumber(item.price)"></span> x <span x-text="item.quantity"></span></p>
                                            
                                            <!-- Hidden inputs for form submission -->
                                            <input type="hidden" :name="`items[${index}][type]`" :value="item.type">
                                            <input type="hidden" :name="`items[${index}][id]`" :value="item.id">
                                            <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                                            <input type="hidden" :name="`items[${index}][discount]`" :value="item.discount">
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <button type="button" @click="decrementItem(index)" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                            </button>
                                            <span class="w-8 text-center font-medium" x-text="item.quantity"></span>
                                            <button type="button" @click="incrementItem(index)" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300" :disabled="item.type === 'product' && item.quantity >= item.maxStock">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                            <button type="button" @click="removeItem(index)" class="w-8 h-8 flex items-center justify-center rounded-full text-red-600 hover:bg-red-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                        <div class="ml-4 text-right">
                                            <p class="font-semibold text-gray-900">Rp <span x-text="formatNumber(item.price * item.quantity)"></span></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Summary & Payment -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pembayaran</h2>
                            
                            <div class="space-y-3">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span>Rp <span x-text="formatNumber(subtotal)"></span></span>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Diskon</span>
                                    <div class="flex items-center">
                                        <span class="mr-2 text-gray-500">Rp</span>
                                        <input type="number" name="discount" x-model.number="discount" min="0" class="w-28 text-right rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="0">
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between text-lg font-bold text-gray-900">
                                        <span>Total</span>
                                        <span>Rp <span x-text="formatNumber(total)"></span></span>
                                    </div>
                                </div>

                                <div class="pt-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                        <input type="number" name="paid_amount" x-model.number="paidAmount" min="0" step="1000" class="w-full pl-10 text-right text-lg font-bold rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="0" required>
                                    </div>
                                </div>

                                <!-- Quick Amount Buttons -->
                                <div class="grid grid-cols-3 gap-2">
                                    <button type="button" @click="paidAmount = total" class="py-2 px-3 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">Uang Pas</button>
                                    <button type="button" @click="paidAmount = Math.ceil(total / 50000) * 50000" class="py-2 px-3 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">50rb</button>
                                    <button type="button" @click="paidAmount = Math.ceil(total / 100000) * 100000" class="py-2 px-3 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">100rb</button>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-3" x-show="paidAmount >= total && items.length > 0">
                                    <div class="flex justify-between text-green-700 font-semibold">
                                        <span>Kembalian</span>
                                        <span>Rp <span x-text="formatNumber(change)"></span></span>
                                    </div>
                                </div>

                                <div class="pt-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                                    <textarea name="notes" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Catatan tambahan..."></textarea>
                                </div>

                                <button type="submit" :disabled="items.length === 0 || paidAmount < total" :class="items.length === 0 || paidAmount < total ? 'bg-gray-400 cursor-not-allowed' : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700'" class="w-full py-4 text-white font-bold rounded-xl shadow-lg transition-all duration-200 mt-4">
                                    <span x-show="items.length === 0">Tambahkan Item</span>
                                    <span x-show="items.length > 0 && paidAmount < total">Jumlah Bayar Kurang</span>
                                    <span x-show="items.length > 0 && paidAmount >= total">Proses Transaksi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- New Customer Modal -->
        <div x-show="showNewCustomerModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black opacity-50" @click="showNewCustomerModal = false"></div>
                <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Pelanggan Baru</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama *</label>
                            <input type="text" x-model="newCustomer.name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                            <input type="text" x-model="newCustomer.phone" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                            <textarea x-model="newCustomer.address" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" @click="showNewCustomerModal = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                        <button type="button" @click="saveNewCustomer()" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Vehicle Modal -->
        <div x-show="showNewVehicleModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black opacity-50" @click="showNewVehicleModal = false"></div>
                <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Kendaraan Baru</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Plat Nomor *</label>
                            <input type="text" x-model="newVehicle.license_plate" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 uppercase" placeholder="B 1234 XYZ" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Merk *</label>
                                <input type="text" x-model="newVehicle.brand" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Honda" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Model *</label>
                                <input type="text" x-model="newVehicle.model" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Vario 125" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                                <input type="text" x-model="newVehicle.year" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="2023">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Warna</label>
                                <input type="text" x-model="newVehicle.color" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Hitam">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" @click="showNewVehicleModal = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                        <button type="button" @click="saveNewVehicle()" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function posApp() {
            return {
                // State
                items: [],
                customerId: '',
                vehicleId: '',
                mechanicId: '',
                discount: 0,
                paidAmount: 0,
                activeTab: 'products',
                productSearch: '',
                serviceSearch: '',
                showNewCustomerModal: false,
                showNewVehicleModal: false,
                vehicles: [],
                
                // New customer/vehicle forms
                newCustomer: { name: '', phone: '', address: '' },
                newVehicle: { license_plate: '', brand: '', model: '', year: '', color: '' },

                // Initial data from backend
                allCustomers: @json($customers),

                // Computed
                get subtotal() {
                    return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },
                get total() {
                    return Math.max(0, this.subtotal - this.discount);
                },
                get change() {
                    return Math.max(0, this.paidAmount - this.total);
                },

                // Methods
                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                },

                addItem(type, id, name, price, maxStock) {
                    if (type === 'product' && maxStock <= 0) return;
                    
                    const existing = this.items.find(item => item.type === type && item.id === id);
                    if (existing) {
                        if (type === 'product' && existing.quantity >= maxStock) {
                            alert('Stok tidak mencukupi!');
                            return;
                        }
                        existing.quantity++;
                    } else {
                        this.items.push({
                            type,
                            id,
                            name,
                            price,
                            quantity: 1,
                            discount: 0,
                            maxStock
                        });
                    }
                },

                incrementItem(index) {
                    const item = this.items[index];
                    if (item.type === 'product' && item.quantity >= item.maxStock) {
                        alert('Stok tidak mencukupi!');
                        return;
                    }
                    item.quantity++;
                },

                decrementItem(index) {
                    if (this.items[index].quantity > 1) {
                        this.items[index].quantity--;
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                },

                loadVehicles() {
                    this.vehicleId = '';
                    if (!this.customerId) {
                        this.vehicles = [];
                        return;
                    }
                    
                    const customer = this.allCustomers.find(c => c.id == this.customerId);
                    if (customer && customer.vehicles) {
                        this.vehicles = customer.vehicles;
                    } else {
                        // Fetch vehicles from API
                        fetch(`/api/customers/search?q=`)
                            .then(response => response.json())
                            .then(data => {
                                const c = data.find(c => c.id == this.customerId);
                                this.vehicles = c ? c.vehicles : [];
                            });
                    }
                },

                async saveNewCustomer() {
                    if (!this.newCustomer.name) {
                        alert('Nama pelanggan harus diisi!');
                        return;
                    }

                    try {
                        const response = await fetch('{{ route("customers.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.newCustomer)
                        });
                        
                        const data = await response.json();
                        if (data.success) {
                            // Add to customers list
                            this.allCustomers.push(data.customer);
                            this.customerId = data.customer.id;
                            this.vehicles = [];
                            this.showNewCustomerModal = false;
                            this.newCustomer = { name: '', phone: '', address: '' };
                            
                            // Reload page to update select options
                            location.reload();
                        }
                    } catch (error) {
                        alert('Gagal menyimpan pelanggan: ' + error.message);
                    }
                },

                async saveNewVehicle() {
                    if (!this.newVehicle.license_plate || !this.newVehicle.brand || !this.newVehicle.model) {
                        alert('Plat nomor, merk, dan model harus diisi!');
                        return;
                    }

                    try {
                        const response = await fetch('{{ route("vehicles.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                ...this.newVehicle,
                                customer_id: this.customerId
                            })
                        });
                        
                        const data = await response.json();
                        if (data.success) {
                            this.vehicles.push(data.vehicle);
                            this.vehicleId = data.vehicle.id;
                            this.showNewVehicleModal = false;
                            this.newVehicle = { license_plate: '', brand: '', model: '', year: '', color: '' };
                        }
                    } catch (error) {
                        alert('Gagal menyimpan kendaraan: ' + error.message);
                    }
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
