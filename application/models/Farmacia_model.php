<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Farmacia_model extends CI_Model {

	public function getAgenda(){
		//$this->db->where("estado","true");
		$resultados = $this->db->get("agenda");
		return $resultados->result();
	}
	public function getcitas(){
		$query = 'SELECT * FROM agenda';
		$result = pg_query($query) or die('La consulta fallo: ' . pg_last_error());
		return $result;
	}
	public function getmedicamentos(){
		$query = 'SELECT idmed,nombregen from cat_medicamentos';
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_dia($fechadia){
		$query = "SELECT * from agenda where fecha='{$fechadia}'";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_mes($mes){
		$query = "SELECT * from agenda where TO_CHAR(fecha,'YYYY-MM')='{$mes}'";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_Dia_medicamento($dia,$med){
		$query = "	SELECT count(det_agenda.id_medicamento),cat_medicamentos.nombregen
					from agenda,det_agenda,cat_medicamentos
					where agenda.fecha='{$dia}' and det_agenda.id_medicamento='{$med}' and agenda.id=det_agenda.id_agenda 
					and cat_medicamentos.idmed=det_agenda.id_medicamento
					group by cat_medicamentos.nombregen";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_Dia_medicamento_info($dia,$med){
		$query = "	SELECT agenda.paciente,cat_medicamentos.nombregen,det_agenda.dosis,agenda.fecha
					from agenda,det_agenda,cat_medicamentos
					where agenda.fecha='{$dia}' and det_agenda.id_medicamento='{$med}' and agenda.id=det_agenda.id_agenda 
					and cat_medicamentos.idmed=det_agenda.id_medicamento
					ORDER BY fecha ASC;";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_Mes_medicamento($mes,$med){
		$query = 	"SELECT count(det_agenda.id_medicamento),cat_medicamentos.nombregen
					from agenda,det_agenda,cat_medicamentos
					where TO_CHAR(agenda.fecha,'YYYY-MM')='{$mes}' and det_agenda.id_medicamento='{$med}' and agenda.id=det_agenda.id_agenda 
					and cat_medicamentos.idmed=det_agenda.id_medicamento
					group by cat_medicamentos.nombregen	";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_Mes_medicamento_info($mes,$med){
		$query = "	SELECT agenda.paciente,cat_medicamentos.nombregen,det_agenda.dosis,agenda.fecha
					from agenda,det_agenda,cat_medicamentos
					where TO_CHAR(agenda.fecha,'YYYY-MM')='{$mes}' and det_agenda.id_medicamento='{$med}' and agenda.id=det_agenda.id_agenda 
					and cat_medicamentos.idmed=det_agenda.id_medicamento
					ORDER BY fecha ASC;";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function reporte_Mes_medicamentos_todos($mes){
		$query = "	SELECT count(det_agenda.id_medicamento),cat_medicamentos.nombregen
					from agenda,det_agenda,cat_medicamentos
					where TO_CHAR(agenda.fecha,'YYYY-MM')='{$mes}' and agenda.id=det_agenda.id_agenda 
					and cat_medicamentos.idmed=det_agenda.id_medicamento
					group by cat_medicamentos.nombregen	";
		$resultado=$this->db->query($query);
		return $resultado->result();
	}
	public function update_surtido($id,$data){
		$this->db->where("id",$id);
		return $this->db->update("agenda",$data);
	}
	public function getMedval_Cita($id){
		$query = "SELECT det_agenda.id_det,cat_medicamentos.idmed,cat_medicamentos.nombregen,det_agenda.dosis
				from agenda,det_agenda,cat_medicamentos
				where agenda.id='{$id}' and agenda.id=det_agenda.id_agenda and det_agenda.id_medicamento=cat_medicamentos.idmed and det_agenda.validacion='true'";
		$resultado=$this->db->query($query);

		return $resultado->result();
	}
	public function getMednoval_Cita($id){
		$query = "SELECT det_agenda.id_det,cat_medicamentos.idmed,cat_medicamentos.nombregen,det_agenda.dosis
				from agenda,det_agenda,cat_medicamentos
				where agenda.id='{$id}' and agenda.id=det_agenda.id_agenda and det_agenda.id_medicamento=cat_medicamentos.idmed and det_agenda.validacion='false'";
		$resultado=$this->db->query($query);

		return $resultado->result();
	}
	
}
