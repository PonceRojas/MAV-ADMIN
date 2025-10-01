<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="row page-titles">

        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor restaurantTitle"><?php echo e(trans('lang.driver_document_details')); ?></h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(url('/dashboard')); ?>"><?php echo e(trans('lang.dashboard')); ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo route('drivers'); ?>"><?php echo e(trans('lang.driver_plural')); ?></a>
                </li>
                <li class="breadcrumb-item active"><?php echo e(trans('lang.driver_document_details')); ?></li>
            </ol>
        </div>

    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                            <li class="nav-item">
                                <a class="nav-link active driver-name"
                                    href="<?php echo url()->current(); ?>"><?php echo e(trans('lang.driver_document_details')); ?></a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div id="data-table_processing" class="dataTables_processing panel panel-default"
                            style="display: none;"><?php echo e(trans('lang.processing')); ?>

                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-success" id="approve-driver-btn">
                                Aprobar Conductor
                            </button>
                            <button type="button" class="btn btn-danger" id="disapprove-driver-btn">
                                Desaprobar Conductor
                            </button>
                        </div>

                        <div class="table-responsive m-t-10 doc-body"></div>
                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" style="max-width: 50%;">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="form-group">
                                            <img id="docImage" src="" style="max-width:100%; max-height:540px; display:block; margin:auto;" />
                                        </div>
                                        <div class="modal-footer">
                                            <a id="downloadDocImage" href="#" download class="btn btn-primary">Descargar imagen</a>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo e(trans('lang.close')); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>z

<script>

    var id="<?php echo $id; ?>";
    var database=firebase.firestore();
    var alldriver=database.collection('driver_users')
    var ref=database.collection('driver_users').where("id","==",id);
    var storageRef=firebase.storage().ref('images');
    var storage=firebase.storage();
    var placeholderImage="<?php echo e(asset('/images/default_user.png')); ?>";
    var driver_details="<?php echo e(trans('lang.driver_details')); ?>";
    var notFound="<?php echo e(trans('lang.doc_not_found')); ?>";
    var docsRef=database.collection('documents').where('enable','==',true);
    var docref=database.collection('driver_document').doc(id);
    var reviewRef=database.collection('review_driver').where("driverId","==",id);
    var requestUrl="<?php echo e(request()->is('drivers/document/*')); ?>";
    var back_photo='';
    var front_photo='';
    var backFileName='';
    var frontFileName='';
    var backFileOld='';
    var frontFileOld='';
    var setLanguageCode=getCookie('setLanguage');
    var defaultLanguageCode=getCookie('defaultLanguage');
    var fcmToken="";

    $(document).ready(async function() {
        jQuery("#overlay").show();
        $('#exampleModal').on('show.bs.modal',function(event) {
            var button=$(event.relatedTarget);
            var img=button.data('image');
            var modal=$(this);
            modal.find('#docImage').attr('src',img);
            modal.find('#downloadDocImage').attr('href',img).attr('target', '_blank');
        });
        ref.get().then(async function(snapshots) {
            var driver=snapshots.docs[0].data();

            if(driver.hasOwnProperty('fcmToken')&&driver.fcmToken!=""&&driver.fcmToken!=null) {
                fcmToken=driver.fcmToken;
            }
            $(".driver-name").text(driver.fullName+"'s"+" <?php echo e(trans('lang.driver_document_details')); ?>")

        });
        var html='';

        var count=0;

        await docsRef.get().then(async function(docSnapshot) {
            html+='<table id="taxTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">';
            html+="<thead>";
            html+='<tr>';
            html+='<th>Name</th>';
            html+='<th>Status</th>';
            html+='<th>Action</th>';
            html+='</tr>';
            html+='</thead>';
            html+='<tbody>';
            html+='</tbody>';
            html+='</table>';

            if(docSnapshot.docs.length) {
                var documents=docSnapshot.docs;

                documents.forEach((ele) => {
                    var doc=ele.data();
                    var docRefs=database.collection('driver_document').doc(id);
                    docRefs.get().then(async function(docrefSnapshot) {

                        var docRef=docrefSnapshot.data()&&docrefSnapshot.data().documents? docrefSnapshot.data().documents.filter(docId => docId.documentId==doc.id)[0]:[];

                        var trhtml='';
                        trhtml+='<tr>';
                        var document_name='';
                        if(docRef&&docRef.hasOwnProperty('documentNumber')) {
                            document_name=docRef.documentNumber;
                        }
                        var title='';
                        if(Array.isArray(doc.title)) {
                            var foundItem=doc.title.find(item => item.type===setLanguageCode);
                            if(foundItem&&foundItem.title!='') {
                                title=foundItem.title;
                            } else {
                                var foundItem=doc.title.find(item => item.type===defaultLanguageCode);
                                if(foundItem&&foundItem.title!='') {
                                    title=foundItem.title;
                                } else {
                                    var foundItem=doc.title.find(item => item.type==='en');
                                    title=foundItem.title;
                                }
                            }

                        }

                        if(docRef&&docRef.hasOwnProperty('backImage')&&docRef.hasOwnProperty('frontImage')) {
                            if(docRef.backImage!=''&&docRef.frontImage!='') {
                                trhtml+='<td>'+title+'&nbsp;&nbsp;<a href="#" class="badge badge-info" data-toggle="modal" data-target="#exampleModal" data-image="'+docRef.frontImage+'" data-id="front" class="open-image">Front</a>&nbsp;<a href="#" class="badge badge-info" data-toggle="modal" data-target="#exampleModal"  data-image="'+docRef.backImage+'" data-id="back" class="open-image">Back</a></td>';
                            } else if(docRef.backImage!='') {
                                trhtml+='<td>'+title+'&nbsp;<a href="#" data-toggle="modal" class="badge badge-info" data-target="#exampleModal" data-id="back" data-image="'+docRef.backImage+'" class="open-image">Back</a></td>';
                            } else if(docRef.frontImage!='') {
                                trhtml+='<td>'+title+'&nbsp;<a href="#" data-toggle="modal" class="badge badge-info" data-target="#exampleModal" data-id="front" class="open-image" data-image="'+docRef.frontImage+'">Front</a></td>';
                            } else {
                                trhtml+='<td>'+title+'</td>';

                            }
                        } else {
                            trhtml+='<td>'+title+'</td>';
                        }

                        var status=docRef&&docRef.verified&&docRef.status=="Approved"? 'Approved':((docRef&&docRef.verified==false&&docRef.status=="DisApproved")? "DisApproved":((typeof docRef=="object"&&docRef.length==0)||docRef==undefined? 'Not Uploaded':'Not Approved'));

                        var display_status='';

                        if(status=="Approved") {
                            display_status='<span class="badge badge-success py-2 px-3">'+status+'</span>';
                        } else if(status=="DisApproved") {
                            display_status='<span class="badge badge-danger py-2 px-3">'+status+'</span>';

                        } else if(status=="Not Approved") {
                            display_status='<span class="badge badge-primary py-2 px-3">'+status+'</span>';

                        } else if(status=="Not Uploaded") {
                            display_status='<span class="badge badge-warning py-2 px-3">'+status+'</span>';

                        }

                        trhtml+='<td>'+display_status+'</td>';
                        trhtml+='<td class="action-btn">';
                        trhtml+='<a href="'+(`/drivers/document/upload/`+id.trim()+`/`+doc.id.trim())+'" data-id="'+doc.id+'"><i class="fa fa-edit"></i></a>&nbsp;';

                        if(status!=='Not Uploaded') {

                            if(status=="DisApproved") {
                                trhtml+='&nbsp;<a href="javascript:void(0);" class="btn btn-sm btn-success verify-doc" id="approve-doc" data-title="'+doc.title+'" data-name="'+document_name+'" data-id="'+doc.id+'"><?php echo e(trans('lang.approve')); ?></a>';

                            } else if(status=="Approved") {
                                trhtml+='&nbsp;<a href="javascript:void(0);" class="btn btn-sm btn-danger verify-doc" id="disapprove-doc" data-title="'+doc.title+'" data-name="'+document_name+'" data-id="'+doc.id+'"><?php echo e(trans('lang.disapprove')); ?></a>';

                            } else {
                                trhtml+='&nbsp;<a href="javascript:void(0);" class="btn btn-sm btn-success verify-doc" id="approve-doc" data-title="'+doc.title+'" data-name="'+document_name+'" data-id="'+doc.id+'"><?php echo e(trans('lang.approve')); ?></a>&nbsp;<a href="javascript:void(0);" class="btn btn-sm btn-danger verify-doc" id="disapprove-doc" data-title="'+doc.title+'" data-name="'+document_name+'" data-id="'+doc.id+'"><?php echo e(trans('lang.disapprove')); ?></a>';

                            }
                        }
                        trhtml+='</td>';
                        trhtml+='</tr>';
                        $("tbody").append(trhtml);

                        count=count+1;

                        if(count==docSnapshot.docs.length) {
                            $('#taxTable').DataTable({
                                order: [[0,'asc']],
                                columnDefs: [
                                    {orderable: false,targets: [1,2]}
                                ],
                            });

                        }
                    })
                });
            }
            $(".doc-body").append(html);
            jQuery("#overlay").hide();

        });

        $('.driver_sub_menu li').each(function() {
            var url=$(this).find('a').attr('href');
            if(url==document.referrer) {
                $(this).find('a').addClass('active');
                $('.driver_menu').addClass('active').attr('aria-expanded',true);
            }
            $('.driver_sub_menu').addClass('in').attr('aria-expanded',true);
        });

    });

    $(document.body).on('click','.redirecttopage',function() {
        var url=$(this).attr('data-url');
        window.location.href=url;
    });

    $(document).on('click','.verify-doc',function() {

        jQuery("#overlay").show();
        var verified=$(this).attr('id')=="approve-doc"? true:false;
        var status=$(this).attr('id')=="approve-doc"? "Approved":"DisApproved";
        var docId=$(this).attr('data-id');
        var docTitle=$(this).attr('data-title');
        var docName=$(this).attr('data-name');
        var docRefsTmp=database.collection('driver_document').doc(id);
        docRefsTmp.get().then(async function(docrefSnapshot) {
            var keydataId=docrefSnapshot.data()&&docrefSnapshot.data().documents? docrefSnapshot.data().documents.findIndex((doc) => doc.documentId==docId):0;
            database.collection('driver_document').doc(id)
                .get().then((doc) => {
                    var objects=doc.data().documents;
                    var objectToupdate=objects[keydataId];
                    objectToupdate.verified=verified;
                    objectToupdate.status=status;
                    objects[keydataId]=objectToupdate;
                    database.collection('driver_document').doc(id).update({
                        documents: objects
                    }).then(async function() {
                        var enableDocIds=await getDocId();
                        await ref.get().then(async function(snapshotsdriver) {
                            if(snapshotsdriver.docs.length>0) {
                                var verification=await driverDocVerification(enableDocIds,snapshotsdriver);
                                if(verification) {
                                    if(status=="DisApproved") {
                                        var sendNotificationStatus=await sendNotification(fcmToken,'Disapproved of your document','Admin is disapproved your '+docTitle+' ('+docName+'). Please submit again.');
                                        if(sendNotificationStatus) {
                                            jQuery("#overlay").hide();
                                            window.location.reload();
                                        }
                                    } else {
                                        jQuery("#overlay").hide();
                                        window.location.reload();
                                    }
                                }
                            } else {
                                jQuery("#overlay").hide();
                                window.location.reload();
                            }
                        })
                        $('li').removeClass('active');
                        $("#documents-tab").addClass('active');
                        $("#documents-tab").click();
                        $(".error_top").html("");
                    }).catch(function(error) {
                        $(".error_top").show();
                        $(".error_top").html("");
                        $(".error_top").append("<p>"+error+"</p>");
                    });
                })
        });

    });

    // Aprobar conductor directamente (auto-generar vehicleInformation y serviceId desde colecciones) Cambio Ponce
    $(document).on('click','#approve-driver-btn',async function() {
        try {
            jQuery("#overlay").show();
            // Obtener un vehicle_type habilitado por defecto
            let vehicleInformation=null;
            try {
                const vtSnap=await database.collection('vehicle_type').where('enable','==',true).limit(1).get();
                if(!vtSnap.empty) {
                    const vtDoc=vtSnap.docs[0];
                    const vtData=vtDoc.data();
                    vehicleInformation={
                        vehicleType: vtData.name||[],
                        vehicleTypeId: vtData.id||vtDoc.id,
                        vehicleColor: 'Blanco',
                        vehicleNumber: '22 AB',
                        seats: '4',
                        registrationDate: firebase.firestore.FieldValue.serverTimestamp()
                    };
                }
            } catch(err) {
                // continuar sin vehicleInformation si falla
            }
            // Obtener un service habilitado por defecto
            let serviceId=null;
            try {
                const svcSnap=await database.collection('service').where('enable','==',true).limit(1).get();
                if(!svcSnap.empty) {
                    const svcDoc=svcSnap.docs[0];
                    const svcData=svcDoc.data();
                    serviceId=svcData.id||svcDoc.id;
                }
            } catch(err) {
                // continuar sin serviceId si falla
            }
            const updatePayload={ 'documentVerification': true };
            if(vehicleInformation) updatePayload['vehicleInformation']=vehicleInformation;
            if(serviceId) updatePayload['serviceId']=serviceId;
            await database.collection('driver_users').doc(id).update(updatePayload);
            jQuery("#overlay").hide();
            window.location.reload();
        } catch (e) {
            jQuery("#overlay").hide();
            alert(e);
        }
    });

    // Desaprobar conductor: eliminar vehicleInformation y serviceId para que se regenere, y marcar no verificado
    $(document).on('click','#disapprove-driver-btn',async function() {
        try {
            jQuery("#overlay").show();
            await database.collection('driver_users').doc(id).update({
                'documentVerification': false,
                'vehicleInformation': firebase.firestore.FieldValue.delete(),
                'serviceId': firebase.firestore.FieldValue.delete(),
                'isOnline': false
            });
            jQuery("#overlay").hide();
            window.location.reload();
        } catch (e) {
            jQuery("#overlay").hide();
            alert(e);
        }
    });
    // Cambio Ponce
    async function getDocId() {
        var enableDocIds=[];
        await database.collection('documents').where('isDeleted','==',false).where('enable',"==",true).get().then(async function(snapshots) {
            await snapshots.forEach((doc) => {
                enableDocIds.push(doc.data().id);
            });
        });
        return enableDocIds;
    }
    async function driverDocVerification(enableDocIds,snapshotsdriver) {
        var isCompleted=false;
        await Promise.all(snapshotsdriver.docs.map(async (driver) => {
            await database.collection('driver_document').doc(driver.id).get().then(async function(docrefSnapshot) {
                if(docrefSnapshot.data()&&docrefSnapshot.data().documents.length>0) {
                    var driverDocId=await docrefSnapshot.data().documents.filter((doc) => doc.verified==true).map((docData) => docData.documentId);
                    if(driverDocId.length>=enableDocIds.length) {
                        await database.collection('driver_users').doc(driver.id).update({'documentVerification': true});
                    } else {
                        await enableDocIds.forEach(async (docId) => {
                            if(!driverDocId.includes(docId)) {
                                await database.collection('driver_users').doc(driver.id).update({'documentVerification': false});
                            }
                        });
                    }
                } else {
                    await database.collection('driver_users').doc(driver.id).update({'documentVerification': false});
                }
            });
            isCompleted=true;
        }));
        return isCompleted;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Mike\Documents\Mujeres Al Volante\MAV-ADMIN\resources\views/drivers/documentIndex.blade.php ENDPATH**/ ?>