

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

    // Modal form helper
    function showFareModal(title, defaults){
        $('#fareModalLabel').text(title);
        $('#fare-dept').val(defaults?.dept||'');
        $('#fare-precioBase').val(defaults?.precioBase??'0');
        $('#fare-distanciaBase').val(defaults?.distanciaBase??'0');
        $('#fare-precioPorKmExtra').val(defaults?.precioPorKmExtra??'0');
        $('#fare-precioPorMinuto').val(defaults?.precioPorMinuto??'0');
        $('#fare-id').val(defaults?.id||'');
        $('#fareModal').modal('show');
        return new Promise(resolve=>{
            $('#fare-save-btn').off('click').on('click', function(){
                const payload = {
                    id: $('#fare-id').val()||null,
                    dept: $('#fare-dept').val(),
                    precioBase: Number($('#fare-precioBase').val()||0),
                    distanciaBase: Number($('#fare-distanciaBase').val()||0),
                    precioPorKmExtra: Number($('#fare-precioPorKmExtra').val()||0),
                    precioPorMinuto: Number($('#fare-precioPorMinuto').val()||0),
                };
                $('#fareModal').modal('hide');
                resolve(payload);
            });
            $('#fare-cancel-btn').off('click').on('click', function(){
                $('#fareModal').modal('hide');
                resolve(null);
            });
        });
    }

    function normalizeKey(str){
        return (str||'').toString().normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim().replace(/[^a-z\s]/g,'').replace(/\s+/g,' ').replace(/\s/g,'-');
    }

    // legacy prompt removed — using modal form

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
        const values = await showFareModal('Nueva tarifa');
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
        const values = await showFareModal('Editar tarifa', { id: id, dept: d.key, precioBase: d.precioBase, distanciaBase: d.distanciaBase, precioPorKmExtra: d.precioPorKmExtra, precioPorMinuto: d.precioPorMinuto });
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

    <!-- Fare modal -->
    <div class="modal fade" id="fareModal" tabindex="-1" role="dialog" aria-labelledby="fareModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fareModalLabel">Nueva tarifa</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="fare-id" />
                    <div class="form-group">
                        <label for="fare-dept">Departamento</label>
                        <input class="form-control" id="fare-dept" placeholder="Ej: Cochabamba" />
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="fare-precioBase">Precio base</label>
                            <input class="form-control" id="fare-precioBase" type="number" step="0.01" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="fare-distanciaBase">Distancia base (km)</label>
                            <input class="form-control" id="fare-distanciaBase" type="number" step="0.01" />
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="fare-precioPorKmExtra">Precio por km extra</label>
                            <input class="form-control" id="fare-precioPorKmExtra" type="number" step="0.01" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="fare-precioPorMinuto">Precio por minuto</label>
                            <input class="form-control" id="fare-precioPorMinuto" type="number" step="0.01" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="fare-cancel-btn" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="fare-save-btn">Guardar tarifa</button>
                </div>
            </div>
        </div>
    </div>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Mike\Documents\Mujeres Al Volante\MAV-ADMIN\resources\views/department_fares/index.blade.php ENDPATH**/ ?>