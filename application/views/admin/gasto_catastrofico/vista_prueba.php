
<html>
       <head>
  <style>
    @page { margin: 190px 50px; }
    #header { position: fixed; left: 0px; top: -164px; right: 0px; height: 80px;  text-align: right; }
    #header2 { position: fixed; left: 0px; top: -155px; right: 0px; height: 80px;  text-align: left; }
    #header3 { position: fixed; left: 0px; top: -60px; right: 0px; height: 80px;  text-align: right; }
    #footer { position: fixed; left: 0px; bottom: -180px; right: 0px; height: 75px;  text-align: right;}
    #footer2 { position: fixed; left: 0px; bottom: -130px; right: 0px; height: 75px;  text-align: left;}
  </style>

<div id="header">
    <p class=MsoNormal ><span lang=ES
    style='font-size:8.4pt;font-family:"Arial",sans-serif;color:#9b9b9b;'> 
     Hospital Regional de Alta Especialidad "Ciudad Salud"<br/> 
                    Direccion General Adjunta<br/>
                    Direccion Medica<br/>
                    Divicion Oncologica<br/>
                    Consulta Externa<br/>  <o:p></o:p></span></p> 
    
</div>

<div id="header2">

    <img src="application/views/admin/notamedica/salud.jpg" />
</div>

<div id="header3">

    <?php 
            $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
            
            $fechaa= new DateTime("now", new DateTimeZone('America/Monterrey'));
            $dia=$fechaa->format("d");
            $hora=$fechaa->format("H");
            $minutos=$fechaa->format("i");
            ?>
             <p class=MsoNormal style='text-align:right;' ><span lang=ES
            style='font-size:11.0pt;font-family:"Arial",sans-serif'><?php echo "Tapachula, Chiapas a ".$dia." de ".$meses[date('n')-1]. " del ".date('Y')." siendo las ".$hora.":".$minutos."hrs" ; ?> <o:p></o:p></span></p> 
</div>

<div id="footer">
        <p class="page"><span lang=ES
        style='font-size:8.0pt;font-family:"Arial",sans-serif'>Carretera  Puerto Madero S/N Km. 15  200, Col. Los Toros <br/>
                                Tapachula, Chiapas C.P. 30830.  Teléfono: (962) 620 1100 Ext. 10002 y 10004  Fax: Ext. 10342 <o:p></o:p></span></p> 
  
     
</div>  

<div id="footer2">
    <p class="page"><img src="application/views/admin/notamedica/logo.jpg" /></p>
</div>  

        <table cellspacing=1 cellpadding=1 class="table">

            <tr>
                <th>Fecha de vencimiento de Poliza:</th>
                <th><?php echo $pac->fin_poliza; ?></th>
                <th>Expediente:</th>
                <th><?php echo $pac->no_exp; ?></th>
            </tr>



        </table><br><br>

        <table border=2 cellspacing=2 cellpadding=2 class="table">

            <tr>
                <th><span lang=ES
                    style='font-size:12.0;font-family:"Arial"'>Fecha de Surtimieto de Farmacia</th>
                <th><span lang=ES
                    style='font-size:12.0;font-family:"Arial"'>Fecha de aplicacion por enfermeria</th>
                <th><span lang=ES
                    style='font-size:11.0;font-family:"Arial"'>Firma del Paciente por recepcion</th>
            </tr>

            <body>

            <tr>
                <th align="right" style="color:#fff";>.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

                        <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

                        <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

            <tr>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
                <th align="right" style="color:#fff">.</th>
            </tr>

           

        </table>

</div>

<hr>
<!-- DATOS DEL MEDICO-->
<table class="table table-striped"> 
    <tr>
         
        <div class="col-md-12">
            <label for="descripcion">Nombre de Medico:</label>
            <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_medico" name="nom_medico[]" readonly>
        </div>
       
    </tr>
</table>

<tr>
<th scope="col">

  <div class="col-md-12"> 
      
      <label for="id_religion">Apellido Paterno de Medico</label>
      <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_medico" name="nom_medico[]" readonly>

  </div>
</th>
     
 <th scope="col">

  <div class="col-md-12">
  
      <label for="id_religion">Apellido Materno de Medico</label>
      <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_pacie" name="nom_medico[]" readonly>
 
     
      
  </div>
 </th>
 
</tr>

<!-- SE CREA TABLA PARA DATOS DE PACIENTE-->
<table class="table table-striped"> 
<tr>
    <div class="col-md-12">
        <label for="descripcion">Nombre de Paciente:</label>
        <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_medico" name="nom_pac[]" readonly>
    </div>
   
</tr>
</table>

<tr>
<th scope="col">

  <div class="col-md-12"> <!-- Se crea para la columna ID Categorias -->
      
      <label for="id_religion">Apellido Paterno de Paciente</label>
      <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_medico" name="nom_pac[]" readonly>
               
  </div>
</th>
 
<th scope="col">
  <div class="col-md-12">
  
      <label for="id_religion">Apellido Materno de Paciente</label>
      <input type="text" value="" style="text-transform: uppercase;" class="form-control" id="nom_pacie" name="nom_pac[]" readonly>
  </div>
</th>

</tr>

<!--TABLA PARA LOS DATOS DE MEDICIONAS-->
<div class="row ">
<div class="col-md-12">
  <table id="example1" class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Clave de Medicamento</th> <!-- Nombre de las columnas-->
            <th>Nombre de Medicamento</th> <!-- Nombre de las columnas-->
            <th>Dosis</th>
            <th>Frecuencia</th>
            <th>Vía Administración</th>
            <th>Fecha Inicio</th>
            <th>Fecha Final</th>
            <th>Descripción</th>
            <th>Aceptado/ No Aceptado</th>
            <th>Comentario</th>
        </tr>
    </thead>

    <tbody>
        
    <tr>
            

      </tr>
    </tbody>
  </table>
</div>
</div>

<div class="row">
  <div class="col-md-12">
    <table id="example1" class="table  table-bordered table-hover">
      <tbody>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>

          <td class="botones">
          <head>
            <div class="form-group">
              <input type="hidden" name="idRec[${i}]" id="id_rec" value=${receta.receta[i].id_detreceta}>
              
              <label class="radio-inline">
                
                <input type="radio" class='activ' val="${i}" name="optradio[${i}]" id="opcion1" value="true" checked> ACEPTADO
              </label>

              <br>
              <label class="radio-inline">
                
                <input type="radio" class='desact' val="${i}"  name="optradio[${i}]"  id="opcion2" value="false" > RECHAZADO
              </label>
              
            </div>

          </head>
          </td>
          <td>
            <textarea style="overflow:auto;resize:none" class='texto_camb${i}' name="coment[${i}]" id="coment${i}" rows="3" cols="25"  disabled></textarea>
              <!--<input type="textarea" class='texto_camb${i}' value='' name="coment[${i}]" id="coment${i}" disabled>-->
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>