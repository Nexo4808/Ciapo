<!-- Content Wrapper. Contains page content -->
<head>
    <!--JQUERY-->
    <script src="<?php echo base_url();?>assets/template/cal/agenda/datepicker/jquery.min.js"></script>

    <!--CSS para los Scripts-->
        <!--FULLCALENDAR-->
    <link href="<?php echo base_url();?>assets/template/cal/agenda/core/main.css" rel='stylesheet' />
    <link href="<?php echo base_url();?>assets/template/cal/agenda/daygrid/main.css" rel='stylesheet' />
    <link href="<?php echo base_url();?>assets/template/cal/agenda/timegrid/main.css" rel='stylesheet'/>
    <link href="<?php echo base_url();?>assets/template/cal/agenda/bootstrap/main.css" rel='stylesheet'/>
    <link href="<?php echo base_url();?>assets/template/cal/agenda/list/main.css" rel='stylesheet'/>
        <!--DATEPICKER-->
    <link href="<?php echo base_url();?>assets/template/cal/agenda/datepicker/css/bootstrap-datepicker.css" rel='stylesheet'/>
    
    <!--Scripts-->
        <!--FULLCALENDAR-->
    <script src="<?php echo base_url();?>assets/template/cal/agenda/core/main.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/core/locales/es.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/daygrid/main.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/timegrid/main.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/interaction/main.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/bootstrap/main.js"></script>
    <script src="<?php echo base_url();?>assets/template/cal/agenda/list/main.js"></script>  
    <script src="<?php echo base_url();?>assets/template/cal/agenda/moment/main.js"></script>
</head>
<style type="text/css">
    td{

        border-style: solid;
        border-width: 1px;
        border-color: #d0bbbb;
        color: black;
        text-align: center;
    }
    .tahe{ text-align: center;
        border-style: solid;
        border-width: 1px;
        border-color: #d0bbbb;
        color: black;
        background: #adadad;
    }
</style>
<script>
    var idcita;
    var calendar;
    var base_url= "<?php echo base_url();?>";
    document.addEventListener('DOMContentLoaded', function() {
        var crearcalendario = document.getElementById('calendario-f');

        calendar = new FullCalendar.Calendar(crearcalendario, {
            plugins: [ 'timeGrid' , 'dayGrid' ,'interaction', 'list', 'moment'],    //Plugin de FullCalendar (SOLO LOS NECESARIOS)
            defaultView: 'dayGridMonth',                                            //Vista por defecto (Mes)
            eventLimit: true,                                                       //Limite de events mostrados en la vista del mes
            selectable: true,
            locale: 'es',                                                           //Idioma (Español)
            handleWindowResize: true,
        //--BOTONES EN LA PARTE SUPERIOR DEL CALENDARIO
            events:'<?php echo base_url();?>mantenimiento/farmacia/citas_json',
            header: {                                                                                                         
                center: 'title',                                //Titulo 
                left: 'listview,timeGridWeek,dayGridMonth',     //Vista Dia, Semana y Mes
                right: 'addEventButton ,prev,today,next',       //Boton Agregar cita y Botones Anterior, Hoy, siguiente 
            },       
            customButtons: {
                listview: {
                  text: 'Día',
                    click: function() {
                        calendar.changeView('listDay');
                    }
                }  
            },                                            
        //--FIN DE LOS BOTONES
            dateClick: function(info) {
                 calendar.changeView('listDay', info.dateStr);
            },
            eventClick: function(info,event) {
                idcita=info.event.id;
                var h = info.event.extendedProps.hora;
                var res = h.substr(0, 4);
                var m = info.event.extendedProps.hora;
                var res2 = h.substr(4, 9);
                $('#tablamedval-vista td').remove();
                $('#tablamednoval-vista td').remove();
                
                $("#id-cita").val(idcita);
                $('#nombreenf').html(info.event.extendedProps.enfermera);
                $('#vistaid').html(info.event.id);
                $('#vistap').html(info.event.title);
                $('#vistaob').html(info.event.extendedProps.observaciones);
                $('#vistaprog').html(info.event.extendedProps.programado);
                $('#vistaexp').html(info.event.extendedProps.expediente);
                $('#vistacdcg').html(info.event.extendedProps.cdgc);
                $('#vistafnac').html(info.event.extendedProps.fecha_nac);
                //$('#vistamedonco').html(info.event.extendedProps.medic_onco);
                //$('#vistamedonco-no').html(info.event.extendedProps.medic_onco_noval);
                //CARGA LOS MEDICAMENTO VALIDADOS EN LA TABLA DE LA VISTA Y EN LA TABLA DEL MODAL EDITAR
                $.ajax({
                    url: base_url + "mantenimiento/Farmacia/medicamentosCita_Validados/" + idcita,
                    type:"POST",
                }).done( function( info ) {
                    var mv = JSON.parse( info );
                    try {
                        for (var i in mv.mv) { 
                            //MODAL VISTA DE LA CITA
                            $("#tablamedval-vista")
                            .append
                            (
                                $('<tr>').append
                                (
                                    $('<td>').append
                                    (
                                        $('<input>').attr('type', 'text').addClass('form-control').attr('value',mv.mv[i].nombregen).attr('readonly','true')
                                    ) 
                                )
                                .append
                                (
                                    $('<td>').append
                                    (
                                      $('<input>').attr('type', 'text').addClass('form-control').attr('value',mv.mv[i].dosis).attr('readonly','true')
                                    ) 
                                )
                            );
                        }
                    }catch(error) {}
                });
                //CARGA LOS MEDICAMENTOS NO VALIDADOS EN LA TABLA DE LA VISTA Y EN LA TABLA DEL MODAL EDITAR
                $.ajax({
                    url: base_url + "mantenimiento/Farmacia/medicamentosCita_Novalidados/" + idcita,
                    type:"POST",
                }).done( function( info ) {
                    var mnv = JSON.parse( info );
                    try {
                        for (var i in mnv.mnv) { 
                            $("#tablamednoval-vista")
                            .append
                            (
                                $('<tr>').append
                                (
                                    $('<td>').append
                                    (
                                        $('<input>').attr('type', 'text').addClass('form-control').attr('value',mnv.mnv[i].nombregen).attr('readonly','true')
                                    ) 
                                )
                                .append
                                (
                                    $('<td>').append
                                    (
                                      $('<input>').attr('type', 'text').addClass('form-control').attr('value',mnv.mnv[i].dosis).attr('readonly','true')
                                    ) 
                                )
                            );
                        }
                    }catch(error) {}
                });
                $('#vistaalt').html(info.event.extendedProps.medic_alter);
                $('#vistaalt-no').html(info.event.extendedProps.medic_alter_noval);
                $('#vistapremed').html(info.event.extendedProps.pre_medic);
                $('#vistafrec').html(info.event.extendedProps.frec_ciclo);
                $('#vistamedt').html(info.event.extendedProps.medico);
                $('#vistaf').html(info.event.extendedProps.fecha);
                $('#vistahc').html(info.event.extendedProps.hora);
                $('#vistaestado').html(info.event.extendedProps.estado);
                $('#ob-surtido').html(info.event.extendedProps.ob_surtido);
                $('#vistasur').html(info.event.extendedProps.surtido);
                if(info.event.extendedProps.surtido=="No surtido"){
                    document.getElementById("botoninf").setAttribute("hidden","true");
                    document.getElementById("confsur").removeAttribute("hidden");
                }
                if(info.event.extendedProps.surtido=="Surtido"){
                    document.getElementById("botoninf").removeAttribute("hidden");
                    document.getElementById("confsur").setAttribute("hidden","true");
                }

                $("#vercita").modal();
            },
          eventColor: '#fff'
        });
        calendar.render();
      });
    $(document).ready(function(){
        $("#carga").fadeOut("slow");
        $('#me').select2();  
        $('#me').change(function(){
            $("#me option:selected").each(function(){
                med = $(this).val();
                tipo = $('#ty').val();
                if(med!="na" && tipo!="na"){
                    document.getElementById("b").removeAttribute("disabled");
                    document.getElementById("b").setAttribute("title","Seleccione una fecha");
                }else{
                    document.getElementById("b").setAttribute("disabled","true");
                    document.getElementById("b").setAttribute("title","Llene los campos de arriva");
                }
            });
        });
        $('#ty').change(function(){
            $("#ty option:selected").each(function(){
                med = $('#me').val();
                tipo = $(this).val();
                if(med!="na" && tipo!="na"){
                    document.getElementById("b").removeAttribute("disabled");
                    document.getElementById("b").setAttribute("title","Seleccione una fecha");
                }else{
                    document.getElementById("b").setAttribute("disabled","true");
                    document.getElementById("b").setAttribute("title","Llene los campos de arriva");
                }
            });
        });
    });
    function infosur(){
        $('#vercita').modal('toggle');
        setTimeout( 
            function abrir(){
                $('#modalinf').modal('toggle');
            }, 500);
    }
</script>

<body>
    <div class="carga" id="carga"><div class="textoc">Cargando Farmacia</div></div>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section name= "cabeza" id="cabeza" class="content-header">
            <h1>
            FARMACIA
            <small>Calendario</small>
            </h1>
            <meta charset="utf-8">
        </section>
        <section class="content">
            <?php if($this->session->flashdata("surtida")):?>
                <div class="alert alert-success alert-dismissible" style="box-shadow: 0px 0px 10px black;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <p><i class="icon fa fa-check"></i><?php echo $this->session->flashdata("surtida"); ?></p>
                </div>
            <?php endif;?>
            <div class="row">
                <div class="col-md-8">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border"><center>AGENDA</center></div>
                        <div class="row"> 
                            <div class="box-body">
                                <div class="col-md-12" id="calendario-f"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border"><center>REPORTES</center></div>
                        <div class="box-body">
                            <label> <i>Reportes de Agenda</i></label>
                                <div class="col-md-12">
                                    <div class="box box-danger box-solid">
                                        <div class="row"> 
                                            <div class="box-body">
                                                <form action="<?php echo base_url();?>mantenimiento/farmacia/consulta_Reporte_dia" method="POST">
                                                    <div class="col-md-12">
                                                        <label>Generar Reporte De Un Dia</label>
                                                        <div class="input-group">
                                                            <input class="form-control" style="border-color:#dd4b39;"  type="date" name="fechareport" id="fechareport" required>
                                                            <div class="input-group-btn">
                                                                <button type="submit" class="btn btn-danger">Generar</button>
                                                            </div>
                                                        </div>
                                                        <label style="color:#dd4b39;"><small>*Seleccione la fecha del reporte</small></label>
                                                    </div>
                                                </form>
                                            </div>    
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="box box-danger box-solid">
                                        <div class="row"> 
                                            <div class="box-body">
                                                <form action="<?php echo base_url();?>mantenimiento/farmacia/consulta_Reporte_Mes" method="POST">
                                                    <div class="col-md-12">
                                                        <label>Generar Reporte Mensual</label>
                                                        <div class="input-group">
                                                            <input class="form-control" style="border-color:#dd4b39;"  type="date" name="fechareport" id="fechareport" required>
                                                            <div class="input-group-btn">
                                                                <button type="submit" class="btn btn-danger">Generar</button>
                                                            </div>
                                                        </div>
                                                        <label style="color:#dd4b39; "><small>*Seleccione la fecha del reporte</small></label>
                                                    </div>
                                                </form>
                                            </div>    
                                        </div>
                                    </div>
                                </div>
                                <hr width="100%" style="border-color: #dd4b39">
                                <label> <i>Reportes de Medicamentos</i></label>
                                <div class="col-md-12">
                                    <div class="box box-danger box-solid">
                                        <div class="row"> 
                                            <div class="box-body">
                                                <form action="<?php echo base_url();?>mantenimiento/farmacia/consulta_Reporte_Medicamentos" method="POST">
                                                    <div class="col-md-12">
                                                        <label>Reporte de un medicamento</label>
                                                        <div class="input-group">
                                                            <select name="me" id="me" class="form-control">
                                                                  <option value="na"></option>
                                                                  <?php foreach ($med as $med): ?>
                                                                    <option value="<?php echo $med->idmed;?>"> <?php echo $med->nombregen;?></option>
                                                                  <?php endforeach ?>
                                                            </select>
                                                            <div class="input-group-addon">
                                                                <span class="fa fa-medkit"></span>
                                                            </div>
                                                        </div>
                                                        <label style="color:#dd4b39; "><small>*Seleccione un Medicamento</small></label>
                                                        <hr style="border-color: #dd4b396e">
                                                        <div class="input-group">
                                                            <select name="ty" id="ty" class="form-control">
                                                                  <option value="na">...</option>
                                                                  <option value="0">Dia</option>
                                                                  <option value="1">Mensual</option>
                                                            </select>
                                                            <div class="input-group-addon">
                                                                <span class="fa fa-calendar-o"></span>
                                                            </div>
                                                        </div>
                                                        <label style="color:#dd4b39; "><small>*Seleccione el tipo de reporte</small></label>
                                                        <hr style="border-color: #dd4b396e">
                                                        <div class="input-group">
                                                            <input class="form-control" style="border-color:#dd4b39;"  type="date" name="fechareport-m" id="fechareport-m" required >
                                                            <div class="input-group-btn">
                                                                <button type="submit" id="b" class="btn btn-danger" disabled title="Llene los campos de arriva">Generar</button>
                                                            </div>
                                                        </div>
                                                        <label style="color:#dd4b39; "><small>*Seleccione la fecha</small></label>
                                                    </div>
                                                </form>
                                            </div>    
                                        </div>
                                    </div>
                                </div>    
                        </div>                       
                    </div>         
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-danger box-solid">
                        <div class="box-header with-border">
                            <h3 class="box-title">Medicamentos recetados el mes de: <?php echo $f?></h3>
                            <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                                <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                            </div>
                        </div>
                        <div class="box-body">
                            <label>Buscar otro mes</label>
                            <form action="<?php echo base_url();?>mantenimiento/farmacia/nueva_Busqueda" method="POST">
                                <div class="input-group">
                                    <input class="form-control" style="border-color:#dd4b39;"  type="date" name="fechabusqueda" id="fechabusqueda" required>
                                    <div class="input-group-btn">
                                        <button type="submit" id="nuevabus" class="btn btn-danger" title="Buscar nuevo mes"><span class="fa fa-search"></span></button>
                                    </div>
                                </div>
                            </form>
                            <div class="row">
                                <div class="box-body">
                                    <table class="col-md-12 table table-bordered table-striped">
                                        <tbody>
                                            <tr style="box-shadow: 0px 0px 4px 0px #ff8a8a;background: #e88a7e">
                                                <th style="text-align: center;font-size: 14px"><small>Nombre del Medicamentos</small></th>
                                                <th style="text-align: center;font-size: 14px"><small>Numero de medicamentos recetados</small></th>
                                            </tr>
                                            <?php foreach ($listmed as $listmed): ?>
                                            <tr>
                                                <td><i><?php echo $listmed->nombregen;?></i></td>
                                                <td><i><?php echo $listmed->count;?></i></td>
                                            </tr>   
                                            <?php endforeach ?>
                                        </tbody>                                    
                                    </table> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>        
            </div>
             
        </section>
        <!-- /.content -->
    </div>
    <!--MODALES USADOS-->
    <!-- Modal vista de las citas -->
            <div class="modal fade bd-example-modal-lg" id="vercita" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" style="color:green;" id="vistap"></h4>
                    </div>
                    <div class="modal-body">
                        <div class="box box-success box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-3"><label>EXPEDIENTE: </label><div id="vistaexp"></div></div>
                                            <div class="col-xs-3"><label>PROGRAMADO: </label><div id="vistaprog"></div></div>
                                            <div class="col-xs-3"><label>FECHA DE NACIMIENTO: </label><div id="vistafnac"></div></div>
                                            <div class="col-xs-3"><label>CARPETA DE GC: </label><div id="vistacdcg"></div></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="box box-danger box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-12"><label>NOMBRE DEL CICLO, FRECUENCIA Y NUMERO DEL CICLO: </label>
                                                <textarea style="border-color: transparent;resize:none;" class="col-xs-12" id="vistaob" rows="3" readonly=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="box box-primary box-solid">
                                    <div class="box-body">
                                        <form role="form">
                                            <table id="tablamedval-vista" class="col-md-12">
                                                <tr>
                                                    <th colspan="4">MEDICAMENTOS ONCOLOGICOS <small>(Validados)</small></th>
                                                </tr>
                                                <tr>
                                                    <th class="tahe" style="background: #3c8dbc"><small>Nombre</small></th>
                                                    <th class="tahe" width="80px" style="background: #3c8dbc"><small>Dosis</small></th>
                                                </tr>                                       
                                            </table>                                
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="box box-warning box-solid">
                                    <div class="box-body">
                                        <form role="form">
                                            <table id="tablamednoval-vista" class="col-md-12">
                                                <tr>
                                                    <th colspan="4">MEDICAMENTOS ONCOLOGICOS <small>(No Validados)</small></th>
                                                </tr>
                                                <tr>
                                                    <th class="tahe" style="background: #f39c12"><small>Nombre</small></th>
                                                    <th class="tahe" width="80px" style="background: #f39c12"><small>Dosis</small></th>
                                                </tr>                                       
                                            </table>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box box-primary box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-12"><label>MEDICAMENTOS ALTERNATIVOS <small>(Validados)</small>: </label>
                                                <textarea style="border-color: transparent;resize:none;" class="col-xs-12" id="vistaalt" rows="2" readonly>
                                                </textarea>
                                                <!--<div id="vistaalt"></div>-->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="box box-warning box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-12"><label>MEDICAMENTOS ALTERNATIVOS <small>(No Validados)</small>: </label>
                                                <textarea style="border-color: transparent;resize:none;" class="col-xs-12" id="vistaalt-no" rows="2" readonly>
                                                </textarea>
                                                <!--<div id="vistaalt-no"></div>-->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="box box-primary box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-12"><label>PREMEDICACION: </label>
                                                <textarea style="border-color: transparent;resize:none;" class="col-xs-12" id="vistapremed" rows="2" readonly>
                                                </textarea>
                                                <!--<div id="vistapremed"></div>-->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="box box-warning box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-4"><label>MEDICO TRATANTE: </label><div class="col-md-12" id="vistamedt"></div></div>
                                            <div class="col-xs-4"><label>FRECUENCIA: </label><div id="vistafrec"></div></div>
                                            <div class="col-xs-4"><label>ESTADO: </label><div id="vistaestado"></div></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="box box-danger box-solid">
                            <div class="box-body">
                                <form role="form">
                                    <div class="row">
                                        <div class="form-group">
                                            <div class="col-xs-4"><label>FECHA DE LA CITA: </label><div id="vistaf"></div></div>
                                            <div class="col-xs-4"><label>HORA: </label><div id="vistahc"></div></div>
                                            <div class="col-xs-4"><label>SURTIDO: </label>
                                                <div class="row">
                                                    <div class="col-xs-3" id="vistasur"></div>
                                                    <div class="col-xs-3" id="botoninf">
                                                        <button type="button" id="btn-info-sur" onclick="infosur()" class="btn btn-info btn-flat" title="Ver observaciones" style="border-radius: 90px;"><span class="fa fa-info"></span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                  </div>
                  <CENTER>Agendada Por:<h5 class="modal-title" style="color:black;" id="nombreenf"></h5></CENTER>
                  <div class="modal-footer">                        
                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal" >CERRAR <span class="fa fa-close"></button>
                        <button type="submit" class="btn btn-primary pull-right" onclick="infosur()">Marcar como surtida <span class="fa fa-check"></span></button>
                  </div>
                </div>
              </div>
            </div>
    <!-- Modal Observaciones-->
            <div class="modal fade" id="modalinf" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                            <h4 class="modal-title">Observaciones del Surtido</h4>
                        </div>
                        <form action="<?php echo base_url();?>mantenimiento/farmacia/update" method="POST">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <textarea style="resize:none;" class="col-md-12" rows="3" id="ob-surtido" name="ob-surtido" required=""></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-xs-12">
                                    <div class="pull-left">
                                        <button type="button" class="btn btn-danger pull-left" data-dismiss="modal" >CERRAR 
                                            <span class="fa fa-close">
                                        </button>
                                    </div>
                                    <div class="pull-right" id="confsur">
                                        <input type="text" name="id-cita" id="id-cita" hidden="">  
                                        <button type="submit" class="btn btn-success">Confirmar <span class="fa fa-check"></span></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    <!--FIN MODALES USADOS-->
</body>


