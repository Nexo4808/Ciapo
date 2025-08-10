 var idcita;
    var calendar;
    document.addEventListener('DOMContentLoaded', function() {
        var crearcalendario = document.getElementById('calendario');

        calendar = new FullCalendar.Calendar(crearcalendario, {
            plugins: [ 'timeGrid' , 'dayGrid' ,'interaction', 'list', 'moment'],    //Plugin de FullCalendar (SOLO LOS NECESARIOS)
            defaultView: 'dayGridMonth',                                            //Vista por defecto (Mes)
            eventLimit: true,                                                       //Limite de events mostrados en la vista del mes
            selectable: true,
            locale: 'es',                                                           //Idioma (Español)
            handleWindowResize: true,
        //--BOTONES EN LA PARTE SUPERIOR DEL CALENDARIO
            events:'<?php echo base_url();?>mantenimiento/agenda/citas_json',
            header: {                                                                                                         
                center: 'title',                                //Titulo 
                left: 'listview,timeGridWeek,dayGridMonth',     //Vista Dia, Semana y Mes
                right: 'addEventButton ,prev,today,next',       //Boton Agregar cita y Botones Anterior, Hoy, siguiente 
            },                                                  
            customButtons: {
                addEventButton: {
                  text: 'Agregar cita',
                    click: function() {
                        $("#addcita").modal();
                    }
                },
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
                $('#nombreenf').html(info.event.extendedProps.enfermera);
                $('#vistaid').html(info.event.id);
                $('#vistap').html(info.event.title);
                $('#vistaob').html(info.event.extendedProps.observaciones);
                $('#vistaprog').html(info.event.extendedProps.programado);
                $('#vistaexp').html(info.event.extendedProps.expediente);
                $('#vistacdcg').html(info.event.extendedProps.cdgc);
                $('#vistafnac').html(info.event.extendedProps.fecha_nac);
                $('#vistamedonco').html(info.event.extendedProps.medic_onco);
                $('#vistamedonco-no').html(info.event.extendedProps.medic_onco_noval);
                $('#vistaalt').html(info.event.extendedProps.medic_alter);
                $('#vistaalt-no').html(info.event.extendedProps.medic_alter_noval);
                $('#vistapremed').html(info.event.extendedProps.pre_medic);
                $('#vistafrec').html(info.event.extendedProps.frec_ciclo);
                $('#vistamedt').html(info.event.extendedProps.medico);
                $('#vistaf').html(info.event.extendedProps.fecha);
                $('#vistahc').html(info.event.extendedProps.hora);
                $('#vistaestado').html(info.event.extendedProps.estado);
                $('#vistaestado').html(info.event.extendedProps.ob);


                $("#vercita").modal();

                $('#editid').html(info.event.id);
                $('#editexp').html(info.event.extendedProps.expediente);
                $('#editp').html(info.event.extendedProps.paciente); 
                $('#editob').html(info.event.extendedProps.observaciones); 
                $("#editprog").val(info.event.extendedProps.programado);
                $("#edith").val(res);
                $("#editm").val(res2);
                $("#editf").val(info.event.extendedProps.fecha);
                $('#editcdgc').html(info.event.extendedProps.cdgc);
                if(info.event.extendedProps.medic_onco == ""){
                    document.getElementById("editmedonco").setAttribute("readonly","true");
                    document.getElementById("editmedonco").setAttribute("placeholder","No hay medicamentos validados aun");
                }else{
                    $('#editmedonco').html(info.event.extendedProps.medic_onco);
                }
                if(info.event.extendedProps.medic_onco_noval == ""){
                    document.getElementById("editmedonco-no").setAttribute("readonly","true");
                    document.getElementById("editmedonco-no").setAttribute("placeholder","No hay medicamentos aun");
                }else{
                    $('#editmedonco-no').html(info.event.extendedProps.medic_onco_noval);
                }
                if(info.event.extendedProps.medic_alter == ""){
                    document.getElementById("editmedalt").setAttribute("readonly","true");
                    document.getElementById("editmedalt").setAttribute("placeholder","No hay medicamentos alternativos aun");
                }else{
                    $('#editmedalt').html(info.event.extendedProps.medic_alter);
                }
                if(info.event.extendedProps.medic_alter_noval == ""){
                    document.getElementById("editmedalt-no").setAttribute("readonly","true");
                    document.getElementById("editmedalt-no").setAttribute("placeholder","No hay medicamentos alternativos no validados aun");
                }else{
                    $('#editmedalt-no').html(info.event.extendedProps.medic_alter_noval);
                }
                if(info.event.extendedProps.pre_medic == ""){
                    document.getElementById("editpremed").setAttribute("readonly","true");
                    document.getElementById("editpremed").setAttribute("placeholder","No hay premedicacion aun");
                }else{
                    $('#editpremed').html(info.event.extendedProps.pre_medic);
                }
                
                $('#f-actual').html(info.event.extendedProps.fecha);
                $('#editfrec').html(info.event.extendedProps.frec_ciclo);
                $('#editmedt').html(info.event.extendedProps.medico);
                $('#editestado').html(info.event.extendedProps.estado);
                $('#editenf').html(info.event.extendedProps.enfermera);
                $('#editfnac').html(info.event.extendedProps.fecha_nac);
            },
          eventColor: '#27d824'
        });
        calendar.render();
      });
    //DATE PICKER
    $('.datepicker').datepicker({
    });
    $.fn.datepicker.defaults.autoclose = "true";
    $.fn.datepicker.defaults.todayHighlight = "true";
    $.fn.datepicker.defaults.language = "es";
    //FIN DATEPICKER
    //**TRANCICION DE MODAL VER CITA AL DE EDITAR CITA**
    function editarCita(){
        $('#vercita').modal('toggle');
        setTimeout(function abrir()
                    {
                        $('#modaleditar').modal('toggle');
                    }, 500);
    };
    //FIN FUNCIONES
    function buscarpacienteadd(){
        var base_url= "<?php echo base_url();?>";
        var id = $("#exp").val();
        $("#medonco").val("");
        $("#medonco-no").val("");
        $("#medalt").val("");
        $("#medalt-no").val("");
        $("#premed").val("");
        var medicamentos="";
        var medicamentosno="";
        var medicamentosext="";
        var medicamentosalt="";
        var medicamentosaltno="";
        var si=0;
        var si2=0;
        var si3=0;
        var si4=0;
        var si5=0;
        if(id!=""){
            $.ajax({
                url: base_url + "mantenimiento/agenda/buscar_Datos_Pac/" + id,
                type:"POST",
            }).done( function( info ) {
                var datos = JSON.parse( info );
                try {
                    $("#p").val(datos.datos[0].nombrepx+" "+datos.datos[0].apep_pac+" "+datos.datos[0].apem_pac);
                    $("#cdgc").val(datos.datos[0].desdiag);
                    $("#fnac").val(datos.datos[0].fecha_nac);
                    $("#medt").val(datos.datos[0].nombre+" "+datos.datos[0].ape_pat+" "+datos.datos[0].ape_mat);
                    $("#ob").val(datos.datos[0].observacion);
                    //OBTENER MEDICAMENTOS VALIDADOS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Pac/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosval = JSON.parse( info );
                        try {
                            for (var i in medicamentosval.medicamentosval) {
                                si=1;
                                medicamentos = $("#medonco").val();
                                $("#medonco").val(medicamentos+medicamentosval.medicamentosval[i].nombregen+" - "+medicamentosval.medicamentosval[i].dosis+", \n");
                            }
                            if(si==0){
                                document.getElementById("medonco").setAttribute("readonly","true");
                                document.getElementById("medonco").setAttribute("placeholder","No hay medicamentos validados aun");
                            }
                        }catch(error) {
                        }
                    });
                    //FIN  DE OBTENCION DE MEDICAMENTOS
                    //OBTENCION DE MEDICAMENTOS NO VALIDADOS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Novali_pac/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosnoval = JSON.parse( info );
                        try {
                            for (var i in medicamentosnoval.medicamentosnoval) {
                                si2=1;
                                medicamentosno = $("#medonco-no").val();
                                $("#medonco-no").val(medicamentosno+medicamentosnoval.medicamentosnoval[i].nombregen+" - "+medicamentosnoval.medicamentosnoval[i].dosis+", \n"); 
                            }
                            if(si2==0){
                                document.getElementById("medonco-no").setAttribute("readonly","true");
                                document.getElementById("medonco-no").setAttribute("placeholder","No hay medicamentos aun");
                            }
                        }catch(error) {
                        }

                    });
                    //FIN DE OBTENCION DE MEDICAMENTO NO VALIDADOS
                    //OBTENCION MEDICAMENTO EXTRAS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Pre/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosextra = JSON.parse( info );
                        try {
                            for (var i in medicamentosextra.medicamentosextra) {
                                si3=1;
                                medicamentosext = $("#premed").val();
                                $("#premed").val(medicamentosext+medicamentosextra.medicamentosextra[i].medicamento+" - "+medicamentosextra.medicamentosextra[i].dosis+", \n"); 
                            }
                            if(si3==0){
                                document.getElementById("premed").setAttribute("readonly","true");
                                document.getElementById("premed").setAttribute("placeholder","No hay medicamentos extra");
                            }
                        }catch(error) {
                        }
                    });
                    //FIN OBTENCION DE MEDICAMENTOS EXTRA
                    //OBTENCION MEDICAMENTO ALTERNATIVOS VALIDADOS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Alternativos/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosalter = JSON.parse( info );
                        try {
                            for (var i in medicamentosalter.medicamentosalter) {
                                si4=1;
                                medicamentosalt = $("#medalt").val();
                                $("#medalt").val(medicamentosalt+medicamentosalter.medicamentosalter[i].medicamento+" - "+medicamentosalter.medicamentosalter[i].dosis+", \n"); 
                            }
                            if(si4==0){
                                document.getElementById("medalt").setAttribute("readonly","true");
                                document.getElementById("medalt").setAttribute("placeholder","No hay medicamentos alternativos validados aun");
                            }
                        }catch(error) {
                        }
                    });
                    //FIN OBTENCION DE MEDICAMENTOS ALTERNATIVOS
                    //OBTENCION MEDICAMENTO ALTERNATIVOS NO VALIDADOS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Alternativos_no/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosalterno = JSON.parse( info );
                        try {
                            for (var i in medicamentosalterno.medicamentosalterno) {
                                si5=1;
                                medicamentosaltno = $("#medalt-no").val();
                                $("#medalt-no").val(medicamentosaltno+medicamentosalterno.medicamentosalterno[i].medicamento+" - "+medicamentosalterno.medicamentosalterno[i].dosis+", \n"); 
                            }
                            if(si5==0){
                                document.getElementById("medalt-no").setAttribute("readonly","true");
                                document.getElementById("medalt-no").setAttribute("placeholder","No hay medicamentos alternativos aun");
                            }
                        }catch(error) {
                        }
                    });
                    //FIN OBTENCION DE MEDICAMENTOS NO ALTERNATIVOS
                    document.getElementById("exp").setAttribute("readonly","true");
                    document.getElementById("exp").setAttribute("title","Para buscar un nuevo numero de expediente pulse el boton izquierdo");
                    document.getElementById("btn-buscar-p").setAttribute("disabled","true");
                    document.getElementById("p").setAttribute("readonly","true");
                    document.getElementById("p").setAttribute("title","Para cambiar el paciente busque un nuevo numero de expediente");
                    document.getElementById("fnac").setAttribute("readonly","true");
                    document.getElementById("fnac").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                    document.getElementById("cdgc").setAttribute("readonly","true");
                    document.getElementById("cdgc").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                    document.getElementById("medt").setAttribute("readonly","true");
                    document.getElementById("medt").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                    document.getElementById("ob").setAttribute("readonly","true");
                    document.getElementById("medt").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                    swal({
                        title: 'Paciente Encontrado',
                        type: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Cerrar'
                    });
                }catch(error) {
                    $("#p").val("");
                    $("#medt").val("");
                    swal({
                        title: 'Paciente No Encontrado',
                        text: "Ingrese un numero de expediente con una receta existente",
                        type: 'error',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Cerrar'
                    });             
                }
            });
        }else{
        }
    }
    function limpiar(){
        document.getElementById("exp").removeAttribute("readonly");
        document.getElementById("exp").removeAttribute("title");
        $("#exp").val("");
        document.getElementById("btn-buscar-p").removeAttribute("disabled");
        document.getElementById("p").removeAttribute("readonly");
        document.getElementById("p").removeAttribute("title");
        $("#p").val("");
        document.getElementById("fnac").removeAttribute("readonly");
        document.getElementById("fnac").removeAttribute("title");
        $("#fnac").val("");
        document.getElementById("cdgc").removeAttribute("readonly");
        document.getElementById("cdgc").removeAttribute("title");
        $("#cdgc").val("");
        document.getElementById("medt").removeAttribute("readonly");
        document.getElementById("medt").removeAttribute("placeholder");
        $("#medt").val("");
        document.getElementById("medonco").removeAttribute("readonly");
        document.getElementById("medonco").removeAttribute("placeholder");
        $("#medonco").val("");
        document.getElementById("medonco-no").removeAttribute("readonly");
        document.getElementById("medonco-no").removeAttribute("placeholder");
        $("#medonco-no").val("");
        document.getElementById("premed").removeAttribute("readonly");
        document.getElementById("premed").removeAttribute("placeholder");
        $("#premed").val("");
        document.getElementById("medalt").removeAttribute("readonly");
        document.getElementById("medalt").removeAttribute("placeholder");
        $("#medalt").val("");
        document.getElementById("medalt-no").removeAttribute("readonly");
        document.getElementById("medalt-no").removeAttribute("placeholder");
        $("#medalt-no").val("");
        document.getElementById("ob").removeAttribute("readonly");
        document.getElementById("ob").removeAttribute("title");
        $("#ob").val("");
    }
    function buscarpacienteedit(){
        var base_url= "<?php echo base_url();?>";
        var id = $("#editexp").val();
        var medicamentos="";
        var medicamentosno="";
        var medicamentosext="";
        var medicamentosalt="";
        var medicamentosaltno="";
        var si=0;
        var si2=0;
        var si3=0;
        var si4=0;
        var si5=0;
        $("#editmedonco").val("");
        $("#editmedonco-no").val("");
        $("#editmedonco").val("");
        $("#editpremed").val("");
        $("#editmedalt").val("");
        $("#editmedalt-no").val("");
        if(id!=""){
            $.ajax({
            url: base_url + "mantenimiento/agenda/buscar_Datos_Pac/" + id,
            type:"POST",
        }).done( function( info ) {
            var datos = JSON.parse( info );
            try {
                $("#editp").val(datos.datos[0].nombrepx+" "+datos.datos[0].apep_pac+" "+datos.datos[0].apem_pac);
                $("#editmedt").val(datos.datos[0].nombre+" "+datos.datos[0].ape_pat+" "+datos.datos[0].ape_mat);
                $("#editcdgc").val(datos.datos[0].desdiag);
                $("#editfnac").val(datos.datos[0].fecha_nac);
                $("#editob").val(datos.datos[0].observacion);
                //OBTENCION DE MEDICAMENTOS VALIDADOS
                $.ajax({
                    url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Pac/" + id,
                    type:"POST",
                }).done( function( info ) {
                    var medicamentosval = JSON.parse( info );
                    try {
                        for (var i in medicamentosval.medicamentosval) {
                            si=1;
                            medicamentos = $("#editmedonco").val();
                            $("#editmedonco").val(medicamentos+medicamentosval.medicamentosval[i].nombregen+" - "+medicamentosval.medicamentosval[i].dosis+", \n"); 
                        }
                        if(si==0){
                            document.getElementById("editmedonco").setAttribute("readonly","true");
                            document.getElementById("editmedonco").setAttribute("placeholder","No hay medicamentos validados aun");
                        }else{
                            document.getElementById("editmedonco").removeAttribute("readonly");
                            document.getElementById("editmedonco").removeAttribute("placeholder");
                        }
                    }catch(error) {
                    }
                });
                //OBTENCION DE MEDICAMENTOS NO VALIDADOS
                $.ajax({
                    url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Novali_pac/" + id,
                    type:"POST",
                }).done( function( info ) {
                    var medicamentosnoval = JSON.parse( info );
                    try {
                        for (var i in medicamentosnoval.medicamentosnoval) {
                            si2=1;
                            medicamentosno = $("#editmedonco-no").val();
                            $("#editmedonco-no").val(medicamentosno+medicamentosnoval.medicamentosnoval[i].nombregen+" - "+medicamentosnoval.medicamentosnoval[i].dosis+", \n"); 
                        }
                        if(si2==0){
                            document.getElementById("editmedonco-no").setAttribute("readonly","true");
                            document.getElementById("editmedonco-no").setAttribute("placeholder","No hay medicamentos aun");
                        }else{
                            document.getElementById("editmedonco-no").removeAttribute("readonly");
                            document.getElementById("editmedonco-no").removeAttribute("placeholder");
                        }
                    }catch(error) {}
                });
                //OBTENCION MEDICAMENTO EXTRAS
                $.ajax({
                    url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Pre/" + id,
                    type:"POST",

                    }).done( function( info ) {
                    var medicamentosextra = JSON.parse( info );
                    try {
                        for (var i in medicamentosextra.medicamentosextra) {
                            si3=1;
                            medicamentosext = $("#editpremed").val();
                            $("#editpremed").val(medicamentosext + medicamentosextra.medicamentosextra[i].medicamento+" - "+medicamentosextra.medicamentosextra[i].dosis+", \n"); 
                        }
                        if(si3==0){
                            document.getElementById("editpremed").setAttribute("readonly","true");
                            document.getElementById("editpremed").setAttribute("placeholder","No hay medicamentos extra");
                        }else{
                            document.getElementById("editpremed").removeAttribute("readonly");
                            document.getElementById("editpremed").removeAttribute("placeholder");
                        }
                    }catch(error) {}
                });
                //FIN OBTENCION DE MEDICAMENTOS EXTRA
                //OBTENCION MEDICAMENTO ALTERNATIVOS VALIDADOS
                    $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Alternativos/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosalter = JSON.parse( info );
                        try {
                            for (var i in medicamentosalter.medicamentosalter) {
                                si4=1;
                                medicamentosalt = $("#editmedalt").val();
                                $("#editmedalt").val(medicamentosalt+medicamentosalter.medicamentosalter[i].medicamento+" - "+medicamentosalter.medicamentosalter[i].dosis+", \n"); 
                            }
                            if(si4==0){
                                document.getElementById("editmedalt").setAttribute("readonly","true");
                                document.getElementById("editmedalt").setAttribute("placeholder","No hay medicamentos alternativos validados aun");
                            }else{
                                document.getElementById("editmedalt").removeAttribute("readonly");
                                document.getElementById("editmedalt").removeAttribute("placeholder");
                            }
                        }catch(error) {
                        }
                    });
                //FIN OBTENCION DE MEDICAMENTOS ALTERNATIVOS
                //OBTENCION MEDICAMENTO ALTERNATIVOS NO VALIDADOS
                $.ajax({
                        url: base_url + "mantenimiento/agenda/buscar_Medicamentos_Alternativos_no/" + id,
                        type:"POST",
                    }).done( function( info ) {
                        var medicamentosalterno = JSON.parse( info );
                        try {
                            for (var i in medicamentosalterno.medicamentosalterno) {
                                si5=1;
                                medicamentosaltno = $("#editmedalt-no").val();
                                $("#editmedalt-no").val(medicamentosaltno+medicamentosalterno.medicamentosalterno[i].medicamento+" - "+medicamentosalterno.medicamentosalterno[i].dosis+", \n"); 
                            }
                            if(si5==0){
                                document.getElementById("editmedalt-no").setAttribute("readonly","true");
                                document.getElementById("editmedalt-no").setAttribute("placeholder","No hay medicamentos alternativos aun");
                            }else{
                                document.getElementById("editmedalt-no").removeAttribute("readonly");
                                document.getElementById("editmedalt-no").removeAttribute("placeholder");
                            }
                        }catch(error) {
                        }
                    });
                    //FIN OBTENCION DE MEDICAMENTOS NO ALTERNATIVOS
                document.getElementById("editexp").setAttribute("readonly","true");
                document.getElementById("editexp").setAttribute("title","Para buscar un nuevo numero de expediente pulse el boton izquierdo");
                document.getElementById("btn-buscar-p-edit").setAttribute("disabled","true");
                document.getElementById("editp").setAttribute("readonly","true");
                document.getElementById("editp").setAttribute("title","Para cambiar el paciente busque un nuevo numero de expediente");
                document.getElementById("editfnac").setAttribute("readonly","true");
                document.getElementById("editfnac").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                document.getElementById("editcdgc").setAttribute("readonly","true");
                document.getElementById("editcdgc").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                document.getElementById("editmedt").setAttribute("readonly","true");
                document.getElementById("editmedt").setAttribute("title","Para cambiar este campo busque un nuevo numero de expediente");
                swal({
                    title: 'Paciente Encontrado',
                    type: 'success',
                    text: "Los Campos Han Sido Editados",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Cerrar'
                });
            }catch(error) {
                $("#editp").val("");
                $("#editmedt").val("");
                swal({
                    title: 'Paciente No Encontrado',
                    text: "Ingrese un numero de expediente con una receta existente",
                    type: 'error',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Cerrar'
                });             
            }
        });
        }else{}
    }
    function limpiaredit(){
        document.getElementById("editexp").removeAttribute("readonly");
        document.getElementById("editexp").removeAttribute("title");
        $("#editexp").val("");
        document.getElementById("btn-buscar-p-edit").removeAttribute("disabled");
        document.getElementById("editp").removeAttribute("readonly");
        document.getElementById("editp").removeAttribute("title");
        $("#editp").val("");
        document.getElementById("editfnac").removeAttribute("readonly");
        document.getElementById("editfnac").removeAttribute("title");
        $("#editfnac").val("");
        document.getElementById("editcdgc").removeAttribute("readonly");
        document.getElementById("editcdgc").removeAttribute("title");
        $("#editcdgc").val("");
        document.getElementById("editmedt").removeAttribute("readonly");
        document.getElementById("editmedt").removeAttribute("placeholder");
        $("#editmedt").val("");
        document.getElementById("editmedonco").removeAttribute("readonly");
        document.getElementById("editmedonco").removeAttribute("placeholder");
        $("#editmedonco").val("");
        document.getElementById("editmedonco-no").removeAttribute("readonly");
        document.getElementById("editmedonco-no").removeAttribute("placeholder");
        $("#editmedonco-no").val("");
        document.getElementById("editpremed").removeAttribute("readonly");
        document.getElementById("editpremed").removeAttribute("placeholder");
        $("#editpremed").val("");
        document.getElementById("editmedalt").removeAttribute("readonly");
        document.getElementById("editmedalt").removeAttribute("placeholder");
        $("#editmedalt").val("");
        document.getElementById("editmedalt-no").removeAttribute("readonly");
        document.getElementById("editmedalt-no").removeAttribute("placeholder");
        $("#editmedalt-no").val("");
        document.getElementById("editob").removeAttribute("readonly");
        document.getElementById("editob").removeAttribute("title");
        $("#editob").val("");
    }
    function delet(){
        var base_url= "<?php echo base_url();?>";
        var id = idcita;
        swal({
            title: 'Eliminar',
            text: "¿Esta seguro que desea eliminar esta cita?",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
        }).then((result)=>{
            if(result.value){
                $.ajax({
                    url: base_url + "mantenimiento/agenda/eliminar/" + id,
                    type:"POST",
                    success:function(resp){
                        window.location.href = base_url + resp;
                    }
                });
            }
        })
    };

    $(document).ready(function(){
        $("#carga").fadeOut("slow");    
        $("#tcama").val("na");
        var base_url= "<?php echo base_url();?>";
        $('#tcama').select2();
        $('#edittcama').select2();
        $('#tcama').change(function(){
            $("#tcama option:selected").each(function(){
                ticama = $(this).val();
                if(ticama==0){
                    $.ajax({

                        url: base_url + "mantenimiento/Agenda/camas/" + ticama,
                        type:"POST",

                    }).done( function( info ) {
                        var cama = JSON.parse( info );
                        var html="";
                        for (var i in cama.cama) {

                            html += `   
                                    <option value="${cama.cama[i].descripcion}"> ${cama.cama[i].descripcion} </option>
                                    `
                        }
                        $("#cama").html( html );

                    });
                }else{
                    if(ticama==1){
                        $.ajax({

                            url: base_url + "mantenimiento/Agenda/camas2/" + ticama,
                            type:"POST",

                        }).done( function( info ) {
                            var cama = JSON.parse( info );
                            var html="";
                            for (var i in cama.cama) {

                                html += `  
                                        <option value="${cama.cama[i].descripcion}"> ${cama.cama[i].descripcion} </option>
                                        `
                            }
                            $("#cama").html( html );

                        });             
                    }else{
                        var html1="";
                        html1 += `   
                                    <option value=""></option>
                                `
                        $("#cama").html( html1 );
                    }
                }

            });
        });
        $('#edittcama').change(function(){
            $("#edittcama option:selected").each(function(){
                ticama2 = $(this).val();
                if(ticama2==0){
                    $.ajax({

                        url: base_url + "mantenimiento/Agenda/camas/" + ticama2,
                        type:"POST",

                    }).done( function( info ) {
                        var cama = JSON.parse( info );
                        var html="";
                        for (var i in cama.cama) {

                            html += `   
                                    <option value="${cama.cama[i].descripcion}"> ${cama.cama[i].descripcion} </option>
                                    `
                        }
                        $("#editcama").html( html );

                    });
                }else{
                    if(ticama2==1){
                        $.ajax({

                            url: base_url + "mantenimiento/Agenda/camas2/" + ticama2,
                            type:"POST",

                        }).done( function( info ) {
                            var cama = JSON.parse( info );
                            var html="";
                            for (var i in cama.cama) {

                                html += `   
                                        <option value="${cama.cama[i].descripcion}"> ${cama.cama[i].descripcion} </option>
                                            `
                            }
                            $("#editcama").html( html );

                        });             
                    }else{
                        var html1="";
                        html1 += `   
                                    <option value=""></option>
                                `
                        $("#editcama").html( html1 );
                    }
                }

            });
        });



    });