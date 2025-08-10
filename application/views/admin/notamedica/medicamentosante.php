<!-- Content Wrapper. Contains page content -->
<style type="text/css">
    label,textarea{
        display: inline-block;
        vertical-align: middle;
    }
</style>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
        RECETA
        <small>Agregar</small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="box box-solid">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12">
                        <?php if($this->session->flashdata("exito")):?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <p><i class="icon fa fa-check"></i><?php echo $this->session->flashdata("exito"); ?></p>
                             </div>
                        <?php endif;?>
                        <center><h1>
                        Medicamentos
                        <small>Numero de receta: <?php echo $inforeceta;?></small>
                        </h1></center>
            <div class="box box-danger box-solid">
                <div class="box box-header with-border"></div>
                    <div class="row">

                    <center><h1><small>MEDICAMENTOS</small></h1></center>

                    <center><img class="img-responsive" src="<?php echo base_url();?>assets/template/dist/img/medicina.png" width="100" height="50"></center>
                        
                      <form action="<?php echo base_url();?>mantenimiento/notamedica/storedetreceta" method="POST">
                            
                            <input type="hidden" id="idreceta" name="idreceta" value="<?php echo $inforeceta;?>" >
                            <input type="hidden" id="idnota" name="idnota" value="<?php echo $nota; ?>" >
                            <input type="hidden" id="idnotap" name="idnotap" value="<?php echo $notap; ?>" >


                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center"> 
                                        <label for="cat_med">Medicamento:</label><br>
                                        <select class="form-control" style=" width:300px;height:30px" name="medicamento" id="medicamento">
                                            <?php foreach($cat_medicamentos as $cat_medicamentos):?>
                                                <option value="<?php echo $cat_medicamentos->idmed;?>"> <?php echo $cat_medicamentos->nombregen;?> </option>
                                            
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="dosis">Dosis:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dosis" name="dosis" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Frecuencia:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="frecuencia" name="frecuencia" required>
                                    </div>
                                  </div>
                              </div>
                          </div>

                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center">

                                        <label for="admin">Via de administración:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="administracion" name="administracion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Dilución:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dilucion" name="dilucion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Descripción:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="descripcion" name="descripcion" ></textarea>
                                    </div>
                                  </div>
                              </div>
                          </div>

                          <div class="box-body">
                                <div class="row">
                                    <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Fecha de tratamiento:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="fecha_aplicacion" name="fecha_aplicacion"></textarea>
                                    </div>
                                  </div>
<!---------------------------------------------------------------------------------------------------------------------------------------->
                              <div class='btn btn-success' id="btnNuevoT" onclick="agregar()">
                                Guardar
                              </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <br>
                                        <button type="submit" class="btn btn-success btn-flat">AÑADIR</button>
                                    </div>
                                  </div>

                              </div>
                          </div>

                          <center><h1><small>Lista de Medicamentos</small></h1></center>
                          <div class="table-responsive col-md-12">
                      
                            <table class='table table-bordered table-hover' id="tablaM">
                                
                                    <tr>
                                        <th>Id</th>
                                        <th>Medicamento</th>
                                        <th>Dosis</th>
                                        <th>Frecuencia:</th>
                                        <th>Via de Administración</th>
                                        <th>Dilución</th>
                                        <th>Descripción</th>
                                        <th>Fecha De aplicacion</th>
                                        <th>Opciones</th>
                                    </tr>
                                
                            </table>
                          </div>
            

                      <center><h1><small>PREMEDICACIÓN</small></h1></center>
                      <center><img class="img-responsive" src="<?php echo base_url();?>assets/template/dist/img/extra.png" width="100" height="50"></center>

                              <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center"> 
                                        <label for="cat_med">Medicamento:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="medicamentop" name="medicamentop" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="dosis">Dosis:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dosisp" name="dosisp" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Frecuencia:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="frecuenciap" name="frecuenciap" required>
                                    </div>
                                  </div>
                              </div>
                          </div>

                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center">

                                        <label for="admin">Via de administración:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="administracionp" name="administracionp" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Dilución:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dilucionp" name="dilucionp" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Descripción:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="descripcionp" name="descripcionp"></textarea>
                                    </div>
                                  </div>
                              </div>
                          </div>

                          <div class="box-body">
                                <div class="row">
                                    <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Fecha de tratamiento:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="fecha_aplicacionp" name="fecha_aplicacionp"></textarea>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <br>
                                        <button type="submit" class="btn btn-success btn-flat">AÑADIR</button>
                                    </div>
                                  </div>

                              </div>
                          </div>
                          <!--  div para table responsive -->
                          <div class="table-responsive col-md-12">
                      
                            <table class='table table-bordered table-hover' id="tablap">
                                
                                    <tr>
                                        <th>Medicamento</th>
                                        <th>Dosis</th>
                                        <th>Frecuencia:</th>
                                        <th>Via de Administración</th>
                                        <th>Dilución</th>
                                        <th>Descripción</th>
                                        <th>Fecha De aplicacion</th>
                                        <th>Opciones</th>
                                    </tr>
                                
                            </table>
                          </div>

                        </form>
                    


                       <center><h1><small>PREMEDICACIÓN</small></h1></center>

                       <center><img class="img-responsive" src="<?php echo base_url();?>assets/template/dist/img/extra.png" width="100" height="50"></center>

                        <form action="<?php echo base_url();?>mantenimiento/notamedica/storemedextra" method="POST">

                            <input type="hidden" id="idreceta" name="idreceta" value="<?php echo $inforeceta;?>" >
                            <input type="hidden" id="idnota" name="idnota" value="<?php echo $nota; ?>" >
                            <input type="hidden" id="idnotap" name="idnotap" value="<?php echo $notap; ?>" >


                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center"> 
                                        <label for="cat_med">Medicamento:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="medicamento" name="medicamento" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="dosis">Dosis:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dosis" name="dosis" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Frecuencia:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="frecuencia" name="frecuencia" required>
                                    </div>
                                  </div>
                              </div>
                          </div>

                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center">

                                        <label for="admin">Via de administración:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="administracion" name="administracion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Dilución:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dilucion" name="dilucion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Descripción:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="descripcion" name="descripcion"></textarea>
                                    </div>
                                  </div>
                              </div>
                          </div>

                          <div class="box-body">
                                <div class="row">
                                    <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Fecha de tratamiento:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="fecha_aplicacion" name="fecha_aplicacion"></textarea>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <br>
                                        <button type="submit" class="btn btn-success btn-flat">AÑADIR</button>
                                    </div>
                                  </div>

                              </div>
                          </div>
                        </form>


                      <center><h1><small>ALTERNATIVA DE MEDICAMENTOS</small></h1></center>

                       <center><img class="img-responsive" src="<?php echo base_url();?>assets/template/dist/img/medicina.png" width="100" height="50"></center>

                        <form action="<?php echo base_url();?>mantenimiento/notamedica/storealternativa" method="POST">

                            <input type="hidden" id="idreceta" name="idreceta" value="<?php echo $inforeceta;?>" >
                            <input type="hidden" id="idnota" name="idnota" value="<?php echo $nota; ?>" >
                            <input type="hidden" id="idnotap" name="idnotap" value="<?php echo $notap; ?>" >


                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center"> 
                                        <label for="cat_med">Medicamento:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="medicamento" name="medicamento" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="dosis">Dosis:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dosis" name="dosis" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Frecuencia:</label>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="frecuencia" name="frecuencia" required>
                                    </div>
                                  </div>
                              </div>
                          </div>

                            <div class="box-body">
                                <div class="row">
                                  <div class="col-md-4">
                                            
                                    <div  class="form-group" align="center">

                                        <label for="admin">Via de administración:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="administracion" name="administracion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <label for="frecuencia">Dilución:</label><br>
                                        <input type="text" class="form-control" style=" width:300px;height:30px" id="dilucion" name="dilucion" required>
                                    </div>
                                  </div>

                                  <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Descripción:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="descripcion" name="descripcion"></textarea>
                                    </div>
                                  </div>
                              </div>
                          </div>

                          <div class="box-body">
                                <div class="row">
                                    <div class="col-md-4">  
                                    <div  class="form-group" align="center">
                                        <label for="descrip">Fecha de tratamiento:</label><br>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF; width:300px;height:40px;" id="fecha_aplicacion" name="fecha_aplicacion"></textarea>
                                    </div>
                                  </div>

                                  <div class="col-md-4">
                                    <div  class="form-group" align="center">
                                        <br>
                                        <button type="submit" class="btn btn-success btn-flat">AÑADIR</button>
                                    </div>
                                  </div>

                              </div>
                          </div>
                        </form>

                         <center><h1><small>Lista de Medicamentos</small></h1></center>
                          
                          <center><img class="img-responsive" src="<?php echo base_url();?>assets/template/dist/img/report.png" width="100" height="50"></center>

                         <div class="table-responsive col-md-12">
                            <table id="medicamentostabla" class="table table-responsive table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Medicamento</th>
                                        <th>Dosis</th>
                                        <th>Ciclo</th>
                                        <th>Via de Administración</th>
                                        <th>Fecha De aplicacion</th>
                                        <th>Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php if(!empty($medicamentos)):?>
                                    <?php foreach($medicamentos as $medicamentos):?>
                                        <tr>
                                            <td><?php echo $medicamentos->nombregen;?></td>
                                            <td><?php echo $medicamentos->dosis;?></td>
                                            <td><?php echo $medicamentos->frecuencia;?></td>
                                            <td><?php echo $medicamentos->via_administracion;?></td>
                                            <td><?php echo $medicamentos->fecha_aplicacion;?></td>
                                            
                                                <td>
                                                    <div class="btn-group">
                                                       <a href="<?php echo base_url();?>mantenimiento/notamedica/delete/<?php echo $medicamentos->id_detreceta;?>/<?php echo $notap;?>/<?php echo $nota;?>/<?php echo $inforeceta;?>" class="btn btn-danger"><span class="fa fa-trash"></span></a>
                                                    </div>
                                                </td>
                                        </tr>
                                    <?php endforeach;?>
                                <?php endif;?>

                                <?php if(!empty($medicamentosextra)):?>
                                    <?php foreach($medicamentosextra as $medicamentosextra):?>
                                        <tr>
                                            <td><?php echo $medicamentosextra->medicamento;?></td>
                                            <td><?php echo $medicamentosextra->dosis;?></td>
                                            <td><?php echo $medicamentosextra->frecuencia;?></td>
                                            <td><?php echo $medicamentosextra->via_administracion;?></td>
                                            <td><?php echo $medicamentosextra->fecha_aplicacion;?></td>
                                            
                                                <td>
                                                    <div class="btn-group">
                                                       <a href="<?php echo base_url();?>mantenimiento/notamedica/deletextra/<?php echo $medicamentosextra->id_detreceta;?>/<?php echo $notap;?>/<?php echo $nota;?>/<?php echo $inforeceta;?>" class="btn btn-danger"><span class="fa fa-trash"></span></a>
                                                    </div>
                                                </td>
                                        </tr>
                                    <?php endforeach;?>
                                <?php endif;?>

                                <?php if(!empty($alternativas)):?>
                                    <?php foreach($alternativas as $alternativas):?>
                                        <tr>
                                            <td><?php echo $alternativas->medicamento;?></td>
                                            <td><?php echo $alternativas->dosis;?></td>
                                            <td><?php echo $alternativas->frecuencia;?></td>
                                            <td><?php echo $alternativas->via_administracion;?></td>
                                            <td><?php echo $alternativas->fecha_aplicacion;?></td>
                                            
                                                <td>
                                                    <div class="btn-group">
                                                       <a href="<?php echo base_url();?>mantenimiento/notamedica/deletealternativa/<?php echo $alternativas->id_alternativa;?>/<?php echo $notap;?>/<?php echo $nota;?>/<?php echo $inforeceta;?>" class="btn btn-danger"><span class="fa fa-trash"></span></a>
                                                    </div>
                                                </td>
                                        </tr>
                                    <?php endforeach;?>
                                <?php endif;?>

                                   
                                </tbody>
                            </table>
                        </div>
                </div>
              </div>

                        <table>
                            <br>
                            <br>
                        </table>
              
                      <br>
                      <br>

                        <form action="<?php echo base_url();?>mantenimiento/notamedica/pdf" method="POST">
                            <input type="hidden" value="<?php echo $inforeceta;?>" name="idreceta" id="idreceta">
                            <input type="hidden" value="<?php echo $nota;?>" name="idnota" id="idnota">
                            <input type="hidden" id="idnotap" name="idnotap" value="<?php echo $notap; ?>" >

                            <div class="row">
                                  <div class="col-md-12">    
                                    <div  class="form-group" align="center">
                                        <label for="indicaciones">NOMBRE DEL CICLO:</label>
                                        <textarea class="form-control" style="background-color:#FBFBFB;resize:none;border:solid 1.5px #8199FF;" id="observacion" name="observacion" required></textarea>
                                    </div>
                                  </div>
                            </div><br>
                            
                              <div class="col-md-12">
                                  <div  class="form-group" align="center">
                                    <br>
                                    <button type="submit" class="btn btn-success btn-flat">GUARDAR</button>
                                  </div>
                              </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </section>
    <!-- /.content -->
</div>

<script type="text/javascript">


  $(document).on('click', '.borrar', function (event){
    event.preventDefault();
    $(this).closest('tr').remove();
  });


  function agregar()
  {
    var id = document.getElementById("medicamento").value;
    var m = document.getElementById("medicamento");
    var texto = m.options[m.selectedIndex].text;
    var dosis = document.getElementById("dosis").value;
    var frecuencia = document.getElementById("frecuencia").value;
    var administracion = document.getElementById("administracion").value;
    var dilucion = document.getElementById("dilucion").value;
    var descripcion = document.getElementById("descripcion").value;
    var fecha_aplicacion = document.getElementById("fecha_aplicacion").value;

    $("#tablaM")
    .append
    (
        $('<tr>')
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','idm[]').attr('value',id).attr('readonly',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','nombrem[]').attr('value',texto).attr('readonly',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','dosism[]').attr('value',dosis).attr('required',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','frecuenciam[]').attr('value',frecuencia).attr('required',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','administracionm[]').attr('value',administracion).attr('required',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','dilucionm[]').attr('value',dilucion).attr('required',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','descripcionm[]').attr('value',descripcion).attr('required',true)
            )
        )
        .append
        (
            $('<td>')
            .append
            (
              $('<input>').attr('type', 'text').addClass('form-control').attr('name','fecha_aplicacionm[]').attr('value',fecha_aplicacion).attr('required',true)
            )
        )
        .append
        (
            $('<td>').addClass('text-center')
            .append
            (
              $('<input>').attr('type', 'button').addClass('button borrar').attr('value','Eliminar')
            )
        )

    );

    //comienza la limpieza
    $("#dosis").val('');
    $("#frecuencia").val('');
    $("#administracion").val('');
    $("#dilucion").val('');
    $("#descripcion").val('');
    $("#fecha_aplicacion").val('');
  }




</script>