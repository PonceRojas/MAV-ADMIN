

<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Tarifas por departamento</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>"><?php echo e(trans('lang.dashboard')); ?></a></li>
                <li class="breadcrumb-item active">Tarifas por departamento</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Gestionar tarifas</h4>
                        <button class="btn btn-primary" id="addFareBtn">Nueva tarifa</button>
                    </div>
                    <div class="card-body">
                        <div id="data-table_processing" class="dataTables_processing panel panel-default" style="display:none;"><?php echo e(trans('lang.processing')); ?></div>
                        <div class="table-responsive">
                            <table id="faresTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Departamento</th>
                                        <th>Precio base</th>
                                        <th>Distancia base (km)</th>
                                        <th>Precio por km extra</th>
                                        <th>Precio por minuto</th>
                                        <th>Actualizado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    var database = firebase.firestore();
    var collectionRef = database.collection('department_fares');

    function normalizeKey(str){
        return (str||'').toString().normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim().replace(/[^a-z\s]/g,'').replace(/\s+/g,' ').replace(/\s/g,'-');
    }

    function inputPrompt(title, defaults) {
        return new Promise((resolve) => {
            var dept = prompt(title+" - Departamento (ej: Cochabamba)", defaults?.dept||'');
            if(dept===null) return resolve(null);
            var precioBase = prompt("Precio base", defaults?.precioBase??'0'); if(precioBase===null) return resolve(null);
            var distanciaBase = prompt("Distancia base (km)", defaults?.distanciaBase??'0'); if(distanciaBase===null) return resolve(null);
            var precioPorKmExtra = prompt("Precio por km extra", defaults?.precioPorKmExtra??'0'); if(precioPorKmExtra===null) return resolve(null);
            var precioPorMinuto = prompt("Precio por minuto", defaults?.precioPorMinuto??'0'); if(precioPorMinuto===null) return resolve(null);
            resolve({dept, precioBase: Number(precioBase), distanciaBase: Number(distanciaBase), precioPorKmExtra: Number(precioPorKmExtra), precioPorMinuto: Number(precioPorMinuto)});
        });
    }

    async function loadTable(){
        jQuery("#overlay").show();
        const tbody = document.querySelector('#faresTable tbody');
        tbody.innerHTML='';
        const snap = await collectionRef.orderBy('key').get();
        snap.forEach(doc=>{
            const d = doc.data();
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${d.key||doc.id}</td>
                <td>${d.precioBase??0}</td>
                <td>${d.distanciaBase??0}</td>
                <td>${d.precioPorKmExtra??0}</td>
                <td>${d.precioPorMinuto??0}</td>
                <td>${d.updatedAt? (d.updatedAt.toDate? d.updatedAt.toDate().toLocaleString(): '') : ''}</td>
                <td>
                    <button class="btn btn-sm btn-secondary edit-fare" data-id="${doc.id}">Editar</button>
                    <button class="btn btn-sm btn-danger delete-fare" data-id="${doc.id}">Eliminar</button>
                </td>`;
            tbody.appendChild(tr);
        });
        if($.fn.DataTable.isDataTable('#faresTable')){
            $('#faresTable').DataTable().destroy();
        }
        $('#faresTable').DataTable({order:[[0,'asc']], columnDefs:[{orderable:false, targets:[6]}]});
        jQuery("#overlay").hide();
    }

    $(document).on('click','#addFareBtn',async function(){
        const values = await inputPrompt('Nueva tarifa');
        if(!values) return;
        const key = normalizeKey(values.dept);
        if(!key){ alert('Departamento inválido'); return; }
        const data = {
            key,
            precioBase: values.precioBase,
            precioPorKmExtra: values.precioPorKmExtra,
            precioPorMinuto: values.precioPorMinuto,
            distanciaBase: values.distanciaBase,
            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        };
        await collectionRef.doc(key).set(data, {merge:true});
        loadTable();
    });

    $(document).on('click','.edit-fare',async function(){
        const id = $(this).data('id');
        const doc = await collectionRef.doc(id).get();
        const d = doc.data();
        const values = await inputPrompt('Editar tarifa', {
            dept: d.key,
            precioBase: d.precioBase,
            distanciaBase: d.distanciaBase,
            precioPorKmExtra: d.precioPorKmExtra,
            precioPorMinuto: d.precioPorMinuto
        });
        if(!values) return;
        const key = normalizeKey(values.dept);
        const data = {
            key,
            precioBase: Number(values.precioBase),
            precioPorKmExtra: Number(values.precioPorKmExtra),
            precioPorMinuto: Number(values.precioPorMinuto),
            distanciaBase: Number(values.distanciaBase),
            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        };
        if(key !== id){
            // rename doc
            await collectionRef.doc(key).set(data);
            await collectionRef.doc(id).delete();
        } else {
            await collectionRef.doc(id).set(data, {merge:true});
        }
        loadTable();
    });

    $(document).on('click','.delete-fare',async function(){
        const id = $(this).data('id');
        if(confirm('¿Eliminar tarifa?')){
            await collectionRef.doc(id).delete();
            loadTable();
        }
    });

    $(document).ready(function(){ loadTable(); });
</script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\USUARIO\Documents\MAV-ADMIN\resources\views/department_fares/index.blade.php ENDPATH**/ ?>