<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Search</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/element-plus@2.9.7/dist/index.css">
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        h1 { color: #303133; margin-bottom: 24px; }
        .search-card { margin-bottom: 24px; }
        .price-range { display: flex; align-items: center; gap: 8px; }
        .price-range span { color: #909399; }
    </style>
</head>
<body>
    <div id="app"></div>

    <script type="text/x-template" id="app-template">
        <div class="container">
            <h1>Property Search</h1>

            <el-card class="search-card">
                <el-form :inline="true" @submit.prevent="search">
                    <el-form-item label="Name">
                        <el-input v-model="filters.name" placeholder="Search by name" clearable />
                    </el-form-item>

                    <el-form-item label="Bedrooms">
                        <el-select v-model="filters.bedrooms" placeholder="Any" clearable style="width: 100px">
                            <el-option v-for="n in 5" :key="n" :label="n" :value="n" />
                        </el-select>
                    </el-form-item>

                    <el-form-item label="Bathrooms">
                        <el-select v-model="filters.bathrooms" placeholder="Any" clearable style="width: 100px">
                            <el-option v-for="n in 3" :key="n" :label="n" :value="n" />
                        </el-select>
                    </el-form-item>

                    <el-form-item label="Storeys">
                        <el-select v-model="filters.storeys" placeholder="Any" clearable style="width: 100px">
                            <el-option v-for="n in 3" :key="n" :label="n" :value="n" />
                        </el-select>
                    </el-form-item>

                    <el-form-item label="Garages">
                        <el-select v-model="filters.garages" placeholder="Any" clearable style="width: 100px">
                            <el-option v-for="n in 3" :key="n" :label="n" :value="n" />
                        </el-select>
                    </el-form-item>

                    <el-form-item label="Price Range">
                        <div class="price-range">
                            <el-input-number v-model="filters.price_min" :min="0" :step="10000" placeholder="Min" controls-position="right" style="width: 150px" />
                            <span>&mdash;</span>
                            <el-input-number v-model="filters.price_max" :min="0" :step="10000" placeholder="Max" controls-position="right" style="width: 150px" />
                        </div>
                    </el-form-item>

                    <el-form-item>
                        <el-button type="primary" @click="search" :loading="loading">Search</el-button>
                        <el-button @click="reset">Reset</el-button>
                    </el-form-item>
                </el-form>
            </el-card>

            <el-table :data="results" v-loading="loading" stripe style="width: 100%"
                      empty-text="No properties found matching your criteria.">
                <el-table-column prop="name" label="Name" min-width="180" />
                <el-table-column label="Price" width="150">
                    <template #default="scope">
                        @{{ formatPrice(scope.row.price) }}
                    </template>
                </el-table-column>
                <el-table-column prop="bedrooms" label="Bedrooms" width="110" align="center" />
                <el-table-column prop="bathrooms" label="Bathrooms" width="110" align="center" />
                <el-table-column prop="storeys" label="Storeys" width="100" align="center" />
                <el-table-column prop="garages" label="Garages" width="100" align="center" />
            </el-table>
        </div>
    </script>

    <script src="https://cdn.jsdelivr.net/npm/vue@3.5.13/dist/vue.global.prod.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/element-plus@2.9.7/dist/index.full.min.js"></script>
    <script>
        const { createApp, ref, onMounted } = Vue;

        const app = createApp({
            template: '#app-template',
            setup() {
                const filters = ref({
                    name: '',
                    bedrooms: null,
                    bathrooms: null,
                    storeys: null,
                    garages: null,
                    price_min: null,
                    price_max: null,
                });

                const results = ref([]);
                const loading = ref(false);

                const formatPrice = (price) => '$' + Number(price).toLocaleString();

                const search = async () => {
                    loading.value = true;
                    try {
                        const params = new URLSearchParams();
                        for (const [key, value] of Object.entries(filters.value)) {
                            if (value !== null && value !== '') {
                                params.append(key, value);
                            }
                        }

                        const response = await fetch('/api/properties?' + params);
                        results.value = await response.json();
                    } catch (error) {
                        console.error('Search failed:', error);
                    } finally {
                        loading.value = false;
                    }
                };

                const reset = () => {
                    filters.value = {
                        name: '',
                        bedrooms: null,
                        bathrooms: null,
                        storeys: null,
                        garages: null,
                        price_min: null,
                        price_max: null,
                    };
                    search();
                };

                onMounted(() => search());

                return { filters, results, loading, search, reset, formatPrice };
            }
        });

        app.use(ElementPlus);
        app.mount('#app');
    </script>
</body>
</html>
