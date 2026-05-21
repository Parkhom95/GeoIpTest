<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
?>

    <link href="https://cdn.jsdelivr.net/npm/quasar@2/dist/quasar.prod.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.prod.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quasar@2/dist/quasar.umd.prod.js"></script>

    <div id="geoip-app"></div>

    <script src="/local/modules/vendor.geoip/public/geoip/app.js"></script>
    <div id="geoip-app" class="q-pa-xl"> </div>
<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");