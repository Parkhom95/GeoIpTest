(()=>{
    window.addEventListener('load', function () {

        let {createApp, ref, computed} = Vue;

        let app = createApp({

            template: `
        <div style="max-width: 500px; margin: auto;">

            <q-card bordered>

                <q-card-section>

                    <div class="text-h5">
                        Поиск по GeoIP
                    </div>

                    <div class="text-grey-7">
                        Поиск IP-адресов
                    </div>

                </q-card-section>

                <q-separator></q-separator>

                <q-card-section>

                    <q-input
                        v-model="ip"
                        outlined
                        label="IP адрес"
                        placeholder="8.8.8.8"
                    ></q-input>

                    <q-btn
                        color="primary"
                        class="full-width q-mt-md"
                        label="Поиск"
                    :loading="loading"
                    @click="search"
                    ></q-btn>

            </q-card-section>

            <q-card-section v-if="error">

                <q-banner class="bg-red-1 text-red">
                    {{ error }}
                </q-banner>

            </q-card-section>


            <q-card-section v-if="result">
                <div class="text-caption text-grey">
                    Источник: <b>{{ source }}</b>
                </div>
                <q-list bordered separator>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Страна</q-item-label>
                            <q-item-label>{{ country }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Город</q-item-label>
                            <q-item-label>{{ city }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Широта</q-item-label>
                            <q-item-label>{{ lat }}</q-item-label>
                        </q-item-section>
                    </q-item>

                    <q-item>
                        <q-item-section>
                            <q-item-label caption>Долгота</q-item-label>
                            <q-item-label>{{ lon }}</q-item-label>
                        </q-item-section>
                    </q-item>

                </q-list>

            </q-card-section>

        </q-card>

    </div>`,
            setup() {

                let ip = ref('');

                let loading = ref(false);

                let error = ref('');

                let result = ref(null);
                let country = computed(() =>
                    result.value?.COUNTRY ||
                    result.value?.country ||
                    ''
                );

                let city = computed(() =>
                    result.value?.CITY ||
                    result.value?.city ||
                    ''
                );

                let lat = computed(() =>
                    result.value?.LAT ||
                    result.value?.lat ||
                    ''
                );

                let lon = computed(() =>
                    result.value?.LON ||
                    result.value?.lon ||
                    ''
                );

                let source = computed(() =>
                    result.value?.source || ''
                );

                async function search() {

                    loading.value = true;

                    error.value = '';

                    result.value = null;

                    try {

                        let formData = new FormData();

                        formData.append('ip', ip.value);

                        let response = await fetch(
                            '/geoip/api/',
                            {
                                method: 'POST',
                                body: formData
                            }
                        );

                        let data = await response.json();
                        if (!data.success) {

                            error.value = data.message;

                            return;
                        }

                        result.value = data.result?.data;

                    } catch (e) {

                        error.value = e.message;

                    } finally {

                        loading.value = false;
                    }
                }

                return {
                    ip,
                    loading,
                    error,
                    result,
                    search,
                    country,
                    city,
                    lat,
                    lon,
                    source
                };
            }
        });

        app.use(Quasar);

        app.mount('#geoip-app');
    });
})()
