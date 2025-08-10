<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Farmacia extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model("Farmacia_model");
		if (!$this->session->userdata("login")) {
			redirect(base_url());
		}
	}

	public function index(){
		$fecha=date("Y-m-d");
		$mes = substr($fecha, 0, -3);

		$m = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");			

		$data  = array(
			'med' => $this->Farmacia_model->getmedicamentos(), 
			'listmed' => $this->Farmacia_model->reporte_Mes_medicamentos_todos($mes),
			'f' => $m[date('n')-1]." del ".date('Y'),
		);
		$this->load->view("layouts/header");
		$this->load->view("layouts/aside");
		$this->load->view("admin/Farmacia/list",$data);
		$this->load->view("layouts/footer");
	}
	public function nueva_Busqueda(){
		$fecha=$this->input->post("fechabusqueda");
		$mes = substr($fecha, 0, -3);

		$m = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");			

		$data  = array(
			'med' => $this->Farmacia_model->getmedicamentos(), 
			'listmed' => $this->Farmacia_model->reporte_Mes_medicamentos_todos($mes),
			'f' =>$m[date('n',strtotime($fecha))-1]." del ".date('Y',strtotime($fecha)),
		);
		$this->load->view("layouts/header");
		$this->load->view("layouts/aside");
		$this->load->view("admin/Farmacia/list",$data);
		$this->load->view("layouts/footer");
	}
	public function citas_json(){
		$data=$this->Farmacia_model->getcitas();
		$i=0;
		$array=array();
		while ($row = pg_fetch_array($data, null, PGSQL_ASSOC)) {
			$array[$i]=$row;
			$i++;
		};
		echo json_encode( $array );
	}
	public function consulta_Reporte_dia(){
		$fecha = $this->input->post("fechareport");
		$data  = array(
			'datos' => $this->Farmacia_model->reporte_dia($fecha), 
		);
		$this->load->view("admin/Farmacia/pdf",$data);
	}
	public function consulta_Reporte_Mes(){
		$fecha = $this->input->post("fechareport");
		$mes = substr($fecha, 0, -3);
		$data  = array(
			'datos' => $this->Farmacia_model->reporte_mes($mes), 
		);
		$this->load->view("admin/Farmacia/pdf",$data);
	}
	public function consulta_Reporte_Medicamentos(){
		$idmed = $this->input->post("me");
		$fecha = $this->input->post("fechareport-m");
		$tipo = $this->input->post("ty");
		$mes = substr($fecha, 0, -3);

		$m = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");			
		$f= new DateTime($fecha, new DateTimeZone('America/Monterrey'));
		$d=$f->format("d");		

		if($tipo=="0"){//dia
			$data  = array(
				'datos' => $this->Farmacia_model->reporte_Dia_medicamento($fecha,$idmed),
				'info' => $this->Farmacia_model->reporte_Dia_medicamento_info($fecha,$idmed),
				'fe' => $d." de ".$m[date('n',strtotime($fecha))-1]." del ".date('Y',strtotime($fecha)),
				't' => $tipo
			);
			$this->load->view("admin/Farmacia/pdfmedicamentos",$data);
		}
		if ($tipo=="1") {//mes
			$data  = array(
				'datos' => $this->Farmacia_model->reporte_Mes_medicamento($mes,$idmed),
				'info' => $this->Farmacia_model->reporte_Mes_medicamento_info($mes,$idmed),  
				'fe' => $m[date('n',strtotime($fecha))-1]." del ".date('Y',strtotime($fecha)),
				't' => $tipo
			);
			$this->load->view("admin/Farmacia/pdfmedicamentos",$data);
		}
	}
	public function update(){
		$id = $this->input->post("id-cita");
		$ob = $this->input->post("ob-surtido");
		$data  = array(
			'color' => "#27d824",
			'surtido'=> "Surtido",
			'ob_surtido'=>$ob
		);
		$this->Farmacia_model->update_surtido($id,$data);
		$this->session->set_flashdata("surtida","La cita ha sido marcada como surtida");
		redirect(base_url()."mantenimiento/Farmacia");
	}
	public function medicamentosCita_Validados($id){
		$data  = array(
			'mv' => $this->Farmacia_model->getMedval_Cita($id),//mv = medicamentos validados 
		);
		echo json_encode( $data );
	}
	public function medicamentosCita_Novalidados($id){
		$data  = array(
			'mnv' => $this->Farmacia_model->getMednoval_Cita($id),//mnv = medicamentos no validados 
		);
		echo json_encode( $data );
	}
}

