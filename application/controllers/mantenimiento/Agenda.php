<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model("Agenda_model");
		
	}

	/*=====================================
	  =			  VISTA INICIAL           =	
	  = CARGA LOS COMPONENTES DE LA VISTA =
	  =====================================*/
	public function index(){
		$this->load->view("layouts/header");
		$this->load->view("layouts/aside");
		$this->load->view("admin/Agenda/list");
		$this->load->view("layouts/footer");
	}
	public function camas($id){
		$data  = array(
			'cama' => $this->Agenda_model->getCama($id), 
		);
		echo json_encode( $data );
	}
	public function camas2($id){
		$data  = array(
			'cama' => $this->Agenda_model->getCama2($id), 
		);
		echo json_encode( $data );
	}

	/*===============================================
	  =  LLAMADA AL MODELO PARA CONSULTAR TODAS LAS =
	  =               CITAS CREADAS Y               =
	  = CREA JSON PARA CARGAR LAS CITAS EN LA VISTA =
	  ===============================================*/
	public function citas_json(){
		$data=$this->Agenda_model->getcitas();
		$i=0;
		$array=array();
		while ($row = pg_fetch_array($data, null, PGSQL_ASSOC)) {
			$array[$i]=$row;
			$i++;
		};
		echo json_encode( $array );
	}
	public function medicamentosCita_Validados($id){
		$data  = array(
			'mv' => $this->Agenda_model->getMedval_Cita($id),//mv = medicamentos validados 
		);
		echo json_encode( $data );
	}
	public function medicamentosCita_Novalidados($id){
		$data  = array(
			'mnv' => $this->Agenda_model->getMednoval_Cita($id),//mnv = medicamentos no validados 
		);
		echo json_encode( $data );
	}
	public function eliminar_med_cita($id){
		$this->Agenda_model->delete_Med_cita($id);
	}
	/*======================================================
	  = ENVIA LOS DATOS AL MODELO PARA GUARDAR INFORMACION =
	  ======================================================*/
	public function store(){
		$citasproblema="";

		$expediente = $this->input->post("exp");
		$programado = $this->input->post("prog");
		$paciente = $this->input->post("p");
		$observaciones = $this->input->post("ob");
		$fecha_nac = $this->input->post("fnac");
		$cama = $this->input->post("cama");
		$cdgc = $this->input->post("cdgc");
		$medic_onco = $this->input->post("medonco");
		$medic_onco_noval = $this->input->post("medonco-no");
		$medic_alter = $this->input->post("medalt");
		$medic_alter_noval = $this->input->post("medalt-no");
		$pre_medic = $this->input->post("premed");
		$frec_ciclo = $this->input->post("frec");
		$sesiones = $this->input->post("secc");
		$medico = $this->input->post("medt");
		$fecha = $this->input->post("f");
		$min = $this->input->post("m");
		$hora = $this->input->post("h").$min;
		$nombreenfer = $this->session->userdata("nombre")." ".$this->session->userdata("ape_pat")." ".$this->session->userdata("ape_mat");
		$estado = $this->input->post("estadoc");
		$title = $this->input->post("p")." - ".$cama;
		$start = $this->input->post("f").$hora ;
		$medval = $this->input->post("idmv");
		$dosismedval = $this->input->post("dosismv");
		$mednoval = $this->input->post("idmnv");
		$dosismednoval = $this->input->post("dosismnv");
		
		
		// Llamada al modelo para consultar si la cama esta ocupada
		$repetido = array(
			'ocupado'=>$this->Agenda_model->getHora_Fecha($fecha,$hora,$cama)
		);

		// Validacion de la consulta anterior
		if(!empty($repetido['ocupado'])){
			$this->session->set_flashdata("ocupado","La cama ya esta ocupada a esa hora. Cambie la hora y/o la cama");
			$this->load->view("layouts/header");
			echo '
					<body>
						<div class="carga" id="carga"><div class="textoc">Guardando Cita</div></div>
					</body>
					<script>
						window.onload = function() {
							$("#carga").delay(500).fadeOut(100, function(){
								window.history.back();
							});	
						};
					</script>
					';
		}else{
			$x=1;
			$sesiones=(int)$sesiones;
			$newfrec=$frec_ciclo-1;
			$fecha= date("Y-m-d",strtotime($fecha));
			if($sesiones==1){//.................solo si es una cita
				$data  = array(
					'title' => $title,
					'start' => $start,
					'color' => "#636262",

					'expediente' => $expediente,
					'programado' => $programado,
					'paciente' => $paciente,
					'observaciones' => $observaciones,
					'fecha_nac' => $fecha_nac,
					'cama' => $cama,
					'cdgc' => $cdgc,
					'medic_onco' => $medic_onco,
					'medic_onco_noval' => $medic_onco_noval,
					'medic_alter' => $medic_alter,
					'medic_alter_noval' => $medic_alter_noval,
					'pre_medic' => $pre_medic,
					'frec_ciclo' => "Cada ".$frec_ciclo." Dias",
					'medico' => $medico,
					'enfermera' => $nombreenfer,
					'fecha' => $fecha,
					'hora' => $hora,
					'estado' => $estado,
					'surtido'=> "No surtido",
					'ob_surtido'=>""
				);
				if ($this->Agenda_model->save($data)) {
					$ultid=$this->Agenda_model->ultimacita();
					if(!empty($medval)){
						foreach ($medval as $cont => $medval) {
							$data = array(
								'id_agenda' => $ultid->id, 
								'id_medicamento' => $medval,
								'dosis' => $dosismedval[$cont],
								'validacion' => true
							);
							$this->Agenda_model->guardar_Medicamentos($data);
						}
					}
					if(!empty($mednoval)){
						foreach ($mednoval as $cont => $mednoval) {
							$data = array(
								'id_agenda' => $ultid->id, 
								'id_medicamento' => $mednoval,
								'dosis' => $dosismednoval[$cont],
								'validacion' => false
							);
							$this->Agenda_model->guardar_Medicamentos($data);
						}
					}
				}
			}else{ //----------------------------------Mas de 1 cita
				$data  = array(
					'title' => $title,
					'start' => $start,
					'color' => "#636262",
		
					'expediente' => $expediente,
					'programado' => $programado,
					'paciente' => $paciente,
					'observaciones' => $observaciones,
					'fecha_nac' => $fecha_nac,
					'cama' => $cama,
					'cdgc' => $cdgc,
					'medic_onco' => $medic_onco,
					'medic_onco_noval' => $medic_onco_noval,
					'medic_alter' => $medic_alter,
					'medic_alter_noval' => $medic_alter_noval,
					'pre_medic' => $pre_medic,
					'frec_ciclo' => "Cada ".$frec_ciclo." Dias",
					'medico' => $medico,
					'enfermera' => $nombreenfer,
					'fecha' => $fecha,
					'hora' => $hora,
					'estado' => $estado,
					'surtido'=> "No surtido",
					'ob_surtido'=>""

				);
				if ($this->Agenda_model->save($data)) {
					$ultid=$this->Agenda_model->ultimacita();
					if(!empty($medval)){
						foreach ($medval as $cont => $medval) {
							$data = array(
								'id_agenda' => $ultid->id, 
								'id_medicamento' => $medval,
								'dosis' => $dosismedval[$cont],
								'validacion' => true
							);
							$this->Agenda_model->guardar_Medicamentos($data);
						}
					}
					if(!empty($mednoval)){
						foreach ($mednoval as $cont => $mednoval) {
							$data = array(
								'id_agenda' => $ultid->id, 
								'id_medicamento' => $mednoval,
								'dosis' => $dosismednoval[$cont],
								'validacion' => false
							);
							$this->Agenda_model->guardar_Medicamentos($data);
						}
					}
				}
				while ($x < $sesiones) {
					$fecha = date("Y-m-d",strtotime($fecha." +".$newfrec." days"));
					$x++;
					$data  = array(
						'title' => $title,
						'start' => $fecha.$hora,
						'color' => "#636262",
						
						'expediente' => $expediente,
						'programado' => $programado,
						'paciente' => $paciente,
						'observaciones' => $observaciones,
						'fecha_nac' => $fecha_nac,
						'cama' => $cama,
						'cdgc' => $cdgc,
						'medic_onco' => $medic_onco,
						'medic_onco_noval' => $medic_onco_noval,
						'medic_alter' => $medic_alter,
						'medic_alter_noval' => $medic_alter_noval,
						'pre_medic' => $pre_medic,
						'frec_ciclo' => "Cada ".$frec_ciclo." Dias",
						'medico' => $medico,
						'enfermera' => $nombreenfer,
						'fecha' => $fecha,
						'hora' => $hora,
						'estado' => $estado,
						'surtido'=> "No surtido",
						'ob_surtido'=>""
					);

					$rep = array(
						'ocupado'=>$this->Agenda_model->getHora_Fecha($fecha,$hora,$cama)
					);
					if(!empty($rep['ocupado'])){
						$data  = array(
							'title' => $title,
							'start' => $fecha,
							'color' => "#636262",
							
							'expediente' => $expediente,
							'programado' => $programado,
							'paciente' => $paciente,
							'observaciones' => $observaciones,
							'fecha_nac' => $fecha_nac,
							'cama' => $cama,
							'cdgc' => $cdgc,
							'medic_onco' => $medic_onco,
							'medic_onco_noval' => $medic_onco_noval,
							'medic_alter' => $medic_alter,
							'medic_alter_noval' => $medic_alter_noval,
							'pre_medic' => $pre_medic,
							'frec_ciclo' => "Cada ".$frec_ciclo." Dias",
							'medico' => $medico,
							'enfermera' => $nombreenfer,
							'fecha' => $fecha,
							'hora' => "No establecida(Establezca una)",
							'estado' => $estado,
							'surtido'=> "No surtido",
							'ob_surtido'=>""
						);
						$citasproblema .= $x."(".$fecha."), ";
						$this->session->set_flashdata("problema","La(s) cita(s) numero: ".$citasproblema." no se han podido agendar en el horario establecido. Revise la(s) cita(s) y establezca una hora no ocupada");
					}
					if ($this->Agenda_model->save($data)) {
						$medval = $this->input->post("idmv");
						$dosismedval = $this->input->post("dosismv");
						$mednoval = $this->input->post("idmnv");
						$dosismednoval = $this->input->post("dosismnv");

						$ultid=$this->Agenda_model->ultimacita();

						if(!empty($medval)){
							foreach ($medval as $cont => $medval) {
								$data = array(
									'id_agenda' => $ultid->id, 
									'id_medicamento' => $medval,
									'dosis' => $dosismedval[$cont],
									'validacion' => true
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
						if(!empty($mednoval)){
							foreach ($mednoval as $cont => $mednoval) {
								$data = array(
									'id_agenda' => $ultid->id, 
									'id_medicamento' => $mednoval,
									'dosis' => $dosismednoval[$cont],
									'validacion' => false
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
					}
				}
			}
			$this->session->set_flashdata("exitosave","Cita(s) Guardada(s) Con Exito");
			redirect(base_url()."mantenimiento/Agenda");
		}
	}

	/*=========================================================
	  = ENVIA LOS DATOS AL MODELO PARA ACTUALIZAR INFORMACION =
	  =========================================================*/	
	public function update(){
		$id = $this->input->post("editid");
		$expediente = $this->input->post("editexp");
		$programado = $this->input->post("editprog");
		$paciente = $this->input->post("editp");
		$observaciones = $this->input->post("editob");
		$cama = $this->input->post("editcama");
		$cdgc = $this->input->post("editcdgc");
		$medic_onco = $this->input->post("editmedonco");
		$medic_onco_noval = $this->input->post("editmedonco-no");
		$medic_alter = $this->input->post("editmedalt");
		$medic_alter_noval = $this->input->post("editmedalt-no");
		$pre_medic = $this->input->post("editpremed");
		$frec_ciclo = $this->input->post("editfrec");
		$medico = $this->input->post("editmedt");
		$enfermera = $this->input->post("editenf");
		$fecha = $this->input->post("editf");
		$min = $this->input->post("editm");
		$hora = $this->input->post("edith").$min;
		$estado = $this->input->post("editestado");
		$title = $this->input->post("editp")." - ".$cama;
		$start = $this->input->post("editf").$hora;
		echo ($medic_onco[0]);
		$repetido = array(
			'ocupado'=>$this->Agenda_model->getHora_Fecha($fecha,$hora,$cama)
		);
		$repetido2 =$this->Agenda_model->getid_Repetida($id,$fecha,$hora,$cama);
		$surt = $this->Agenda_model->valiSurtida($id);

		if (!empty($repetido['ocupado'])) {
			if ($repetido2->id==$id) {
				if ($surt->surtido =="Surtido") {
					$data = array(
						'estado' => $estado,	
					);
					if ($this->Agenda_model->update($id,$data)) {
						$this->session->set_flashdata("actualizar","Cita Actualizada");
						$this->session->set_flashdata("surtido","La sita ya ha sido surtida, Solo se pudo editar el campo: estado");
						redirect(base_url()."mantenimiento/agenda");
					}else{
						$this->session->set_flashdata("errora","No se pudo actualizar la informacion");
						redirect(base_url()."mantenimiento/agenda/list");
					}
				}else{
					$data = array(
						'title' => $title,
						'start' => $start,
						'expediente' => $expediente,
						'programado' => $programado,
						'paciente' => $paciente,
						'observaciones' => $observaciones,
						'cama' => $cama,
						'cdgc' => $cdgc,
						'medic_onco' => $medic_onco,
						'medic_onco_noval' => $medic_onco_noval,
						'medic_alter' => $medic_alter,
						'medic_alter_noval' => $medic_alter_noval,
						'pre_medic' => $pre_medic,
						'frec_ciclo' => $frec_ciclo,
						'medico' => $medico,
						'enfermera' => $enfermera,
						'fecha' => $fecha,
						'hora' => $hora,
						'estado' => $estado,	
					);
					if ($this->Agenda_model->update($id,$data)) {
						$this->session->set_flashdata("actualizar","Cita Actualizada");

						$this->Agenda_model->delete_Medic($id);

						$medval = $this->input->post("e-idmv");
						$dosismedval = $this->input->post("e-dmv");
						$mednoval = $this->input->post("e-idmnv");
						$dosismednoval = $this->input->post("e-dmnv");

						if(!empty($medval)){
							foreach ($medval as $cont => $medval) {
								$data = array(
									'id_agenda' => $id, 
									'id_medicamento' => $medval,
									'dosis' => $dosismedval[$cont],
									'validacion' => true
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
						if(!empty($mednoval)){
							foreach ($mednoval as $cont => $mednoval) {
								$data = array(
									'id_agenda' => $id, 
									'id_medicamento' => $mednoval,
									'dosis' => $dosismednoval[$cont],
									'validacion' => false
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
						redirect(base_url()."mantenimiento/agenda");
					}else{
						$this->session->set_flashdata("errora","No se pudo actualizar la informacion");
						redirect(base_url()."mantenimiento/agenda/list");
					}
				}
			}else{
				$this->session->set_flashdata("ocupado","La cama ya esta ocupada a esa hora. Cambie la hora y/o la cama");
				redirect(base_url()."mantenimiento/agenda/");
			}
		}else{
			if ($surt->surtido =="Surtido") {
				$data = array(
					'estado' => $estado,	
				);
				if ($this->Agenda_model->update($id,$data)) {
					$this->session->set_flashdata("actualizar","Cita Actualizada");
					$this->session->set_flashdata("surtido","La sita ya ha sido surtida, Solo se pudo editar el campo: estado");
					redirect(base_url()."mantenimiento/agenda");
				}else{
					$this->session->set_flashdata("errora","No se pudo actualizar la informacion");
					redirect(base_url()."mantenimiento/agenda");
				}
				
			}else{
				$data = array(
					'title' => $title,
					'start' => $start,
					'expediente' => $expediente,
					'programado' => $programado,
					'paciente' => $paciente,
					'observaciones' => $observaciones,
					'cama' => $cama,
					'cdgc' => $cdgc,
					'medic_onco' => $medic_onco,
					'medic_onco_noval' => $medic_onco_noval,
					'medic_alter' => $medic_alter,
					'medic_alter_noval' => $medic_alter_noval,
					'pre_medic' => $pre_medic,
					'frec_ciclo' => $frec_ciclo,
					'medico' => $medico,
					'enfermera' => $enfermera,
					'fecha' => $fecha,
					'hora' => $hora,
					'estado' => $estado,	
				);
				if ($this->Agenda_model->update($id,$data)) {
					$this->session->set_flashdata("actualizar","Cita Actualizada");
					$this->Agenda_model->delete_Medic($id);

						$medval = $this->input->post("e-idmv");
						$dosismedval = $this->input->post("e-dmv");
						$mednoval = $this->input->post("e-idmnv");
						$dosismednoval = $this->input->post("e-dmnv");

						if(!empty($medval)){
							foreach ($medval as $cont => $medval) {
								$data = array(
									'id_agenda' => $id, 
									'id_medicamento' => $medval,
									'dosis' => $dosismedval[$cont],
									'validacion' => true
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
						if(!empty($mednoval)){
							foreach ($mednoval as $cont => $mednoval) {
								$data = array(
									'id_agenda' => $id, 
									'id_medicamento' => $mednoval,
									'dosis' => $dosismednoval[$cont],
									'validacion' => false
								);
								$this->Agenda_model->guardar_Medicamentos($data);
							}
						}
					redirect(base_url()."mantenimiento/agenda");
				}else{
					$this->session->set_flashdata("errora","No se pudo actualizar la informacion");
					redirect(base_url()."mantenimiento/agenda");
				}
			}
		}
	}
	/*================================================
	  = ENVIA LA ID AL MODELO PARA ElIMINAR UNA CITA =
	  ================================================*/
	public function eliminar($id){
		$this->Agenda_model->delete($id);
		$this->session->set_flashdata("hecho","Cita Eliminada");
		echo "mantenimiento/agenda";
	}
	public function eliminar_Medic($id){
		$this->Agenda_model->delete_Medic($id);
	}

	/*=========================================================
	  = SECCION DE BUSCAR PACIENTE Y SUS DATOS PARA LAS CITAS =
	  =========================================================*/
	  
	/* LLAMADA AL MODELO PARA BUSCAR SI EXISTE EL PACIENTE CON UNA RECETA */ 
	public function buscarpac($id){
		$data  = array(
			'paciente' => $this->Agenda_model->getPaciente($id), 
		);
		echo json_encode( $data );
	}

	/* LLAMADA AL MODELO PARA BUSCAR LOS DATOS DEL PACIENTE */
	public function buscar_Datos_Pac($id){
		$data  = array(
			'datos' => $this->Agenda_model->datosPacientes($id), 
		);
		echo json_encode( $data );
	}

	/* LLAMADA AL MODELO PARA BUSCAR LOS MEDICAMENTOS DEL PACIENTE (MEDICAMENTOS VALIDADOS) */
	public function buscar_Medicamentos_Pac($id){
		$data  = array(
			'medicamentosval' => $this->Agenda_model->medicamentosPaciente($id), 
		);
		echo json_encode( $data );
	}

	/* LLAMADA AL MODELO PARA BUSCAR LOS MEDICAMENTOS NO VALIDADOS DEL PACIENTE */
	public function buscar_Medicamentos_Novali_pac($id){
		$data  = array(
			'medicamentosnoval' => $this->Agenda_model->medicamentosnovaliPaciente($id), 
		);
		echo json_encode( $data );
	}

	/* LLAMADA AL MODELO PARA BUSCAR LOS MEDICAMENTOS EXTRAS DEL PACIENTE */
	public function buscar_Medicamentos_Pre($id){
		$data  = array(
			'medicamentosextra' => $this->Agenda_model->medicamentos_Pre($id), 
		);
		echo json_encode( $data );
	}
	public function buscar_Medicamentos_Alternativos($id){
		$data  = array(
			'medicamentosalter' => $this->Agenda_model->medicamentos_Alternativos($id), 
		);
		echo json_encode( $data );
	}
	public function buscar_Medicamentos_Alternativos_no($id){
		$data  = array(
			'medicamentosalterno' => $this->Agenda_model->medicamentos_Alternativos_no($id), 
		);
		echo json_encode( $data );
	}
	/*=============================================================
	  = FIN SECCION DE BUSCAR PACIENTE Y SUS DATOS PARA LAS CITAS =
	  =============================================================*/

	public function reports(){
		$this->load->view("layouts/header");
		$this->load->view("layouts/aside");
		$this->load->view("admin/Agenda/reportes");
		$this->load->view("layouts/footer");	
	}
	public function consulta_Reporte_dia(){
		$fecha = $this->input->post("fechareport");
		$data  = array(
			'datos' => $this->Agenda_model->reporte_dia($fecha), 
		);
		$this->load->view("admin/Agenda/pdf",$data);
	}
	public function consulta_Reporte_Mes(){
		$fecha = $this->input->post("fechareport");
		$mes = substr($fecha, 0, -3);
		$data  = array(
			'datos' => $this->Agenda_model->reporte_mes($mes), 
		);
		$this->load->view("admin/Agenda/pdf",$data);
	}
}

