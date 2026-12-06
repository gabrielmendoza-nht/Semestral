</main>

    <?php if ($usaDataTables ?? false): ?>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script>
            // Convierte en DataTable toda tabla con la clase "tabla-datos"
            $(function () {
                $('.tabla-datos').DataTable({
                    language: { url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json' },
                    pageLength: 10,
                    columnDefs: [{ orderable: false, targets: 'sin-orden' }]
                });
            });
        </script>
    <?php endif; ?>

    <?php
    // $scriptJs puede ser un archivo o una lista de archivos (rutas del proyecto o https://...)
    foreach ((array) ($scriptJs ?? []) as $archivoJs):
        if (!is_string($archivoJs) || $archivoJs === '') { continue; }
        $srcJs = preg_match('#^https?://#i', $archivoJs) ? $archivoJs : BASE_URL . $archivoJs;
    ?>
        <script src="<?= e($srcJs) ?>"></script>
    <?php endforeach; ?>

</body>
</html>