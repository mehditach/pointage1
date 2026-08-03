<?php
App::uses('AppController', 'Controller');
/**
 * Mails Controller
 *
 * @property Mail $Mail
 * @property PaginatorComponent $Paginator
 */
class MailsController extends AppController {

public $jours =  array(
				'0' => 'Chaque jour',
				'1' => 'Lundi',
				'2' => 'Mardi',
				'3' => 'Mercredi',
				'4' => 'Jeudi',
				'5' => 'Vendredi',
				'6' => 'Samedi',
				'7' => 'Dimanche',
				'10'=>"Chaque mois"
			);
			
public $functions=array("mail_fin_contrat"=>"mail fin contrat","mail_absence_now"=>"mail absence now","mail_retard"=>"mail retard");

	public function index() {
		$this->Mail->recursive = 0;
		$mails=$this->Mail->find("all");
		$this->loadModel("User");
		$this->loadModel("Departement");
		$users=$this->User->find("list");
		$departements=$this->Departement->find("list");
		$this->set("jours",$this->jours);
		$this->set("function",$this->functions);
		$this->set(compact("mails","users","departements"));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Mail->exists($id)) {
			throw new NotFoundException(__('Invalid mail'));
		}
		$options = array('conditions' => array('Mail.' . $this->Mail->primaryKey => $id));
		$this->set('mail', $this->Mail->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) 
		{
			$this->request->data['Mail']['departements'] = implode(',', $this->request->data['Mail']['departements']);
			$this->request->data['Mail']['users'] = implode(',', $this->request->data['Mail']['users']);

			
			$this->Mail->create();
			if ($this->Mail->save($this->request->data)) 
			{
				$this->Session->setFlash(__('La configuration de mail à été enregistré'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__("La mail  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
			}
		}
		$this->loadModel("User");
		$this->loadModel("Departement");
		$users=$this->User->find("list");
		$departements=$this->Departement->find("list");
		$this->set("jours",$this->jours);
		$this->set("function",$this->functions);
		$this->set(compact("users","departements"));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	
/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		$this->Mail->id = $id;
		if (!$this->Mail->exists()) {
			throw new NotFoundException(__('Invalid mail'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Mail->delete()) {
			$this->Session->setFlash(__('La Mail à été supprimer'));
			return $this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Mail was not deleted'));
		return $this->redirect(array('action' => 'index'));
	}
	
	
	
	function system_sendmail($id=null)
	{
		$date_debut=date('Y-m-01');
		$date_fin=date('Y-m-t');
		$date=date('Y-m-d');
		$mail=$this->Mail->findById($id);
		
		debug($mail);exit();
		$cumule=3;
		$this->mail_fin_contrat($mail,$date,$jour_avant_fin);
		$this->mail_absence_now($mail,$date);
		$this->mail_retard($cumule,$mail,$date_debut,$date_fin);
		exit();
	}
	
	function mail_absence_now($mail,$date)
	{
		
		$this->loadModel("User");
		$users = $this->User->find('list',array("conditions"=>array("User.archive=1")));
		$ids = 0;
		foreach ($users as $k => $v)
		{
            $ids = $ids . "," . $k;
		}
		$userss = new UsersController;
		$users = $userss->system_get_pointage($ids, $date, $date);
		$titre="Absence : (AB) le $date";
		$message="";
		foreach($users as $user)
		{
			$absent=$user["datauser"]["etat"]["A"];
			if($absent!=0)
			{
				$message=$message."L'opérateur (".$user["User"]["Emploi_occupe"].")  ".$user["User"]["Emploi_occupe"].", Le $date, est abscent aujourd'hui. ";
			}
		}
		App::uses('CakeEmail', 'Network/Email');
		
		if($message!="")
		{
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre);
			$Email->send($message);
		}
		return 0;
	}
	
	
	function mail_retard($cumule,$mail,$date_debut,$date_fin)
	{
		$this->loadModel("User");
		$users = $this->User->find('list',array("conditions"=>array("User.archive=1")));
		$ids = 0;
		foreach ($users as $k => $v)
		{
            $ids = $ids . "," . $k;
		}
		$userss = new UsersController;
		$users = $userss->system_get_pointage($ids, $date_debut, $date_fin);
		$titre_retard="Retard $cumule fois par mois : (CR)";
		$titre_absence="Absence $cumule fois Par mois : (CAB) ";
		$message="";
		$message_absence="";
		foreach($users as $user)
		{
			$retard=$user["datauser"]["etat"]["RT"];
			$absent=$user["datauser"]["etat"]["A"];
			if($retard>=$cumule || $absent>=$cumule)
			{
				$dates="";
				$dates_absence="";
				foreach($user["Etat"] as $date=>$v)
				{
					if($v[0]["etat"]=="RT" && $retard>=$cumule)
					{
						$dates=$dates."\n- le $date Entrée :".$v[0]["in"]." durée de retard : ".$v[0]["late_in"]." min";
					}
					if($v[0]["etat"]=="A" && $absent>=$cumule)
					{
						$dates_absence=$dates_absence."\n - le $date\n";
					}
				}
				if($dates!="")
				{
					$message=$message."\n L'opérateur ".$user["User"]["name"]." a cumulé $retard retard durant le mois ".date("m")." ,  les retrards sont réparties comme suit : \n $dates \n\n\n";
				}
				if($dates_absence!="")
				{
					$message_absence=$message_absence."\n L'opérateur ".$user["User"]["name"]." a cumulé $retard absence durant le mois ".date("m")." ,  les absences sont réparties comme suit : \n $dates_absence \n\n\n";
				}
			}
		}
		
		
		if($message!="")
		{
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre_retard);
			$Email->send($message);
		}
		if($message_absence!="")
		{
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre_absence);
			$Email->send($message_absence);
		}
		return 0;
	}
	
	
	function fin_contrat($mail,$date,$jour_avant_fin)
	{
		$this->loadModel("User");
		$this->User->recursive=-1;
		$date = date('Y-m-d',strtotime("+$jour_avant_fin days",strtotime($date)));
		$users = $this->User->find('all',array("conditions"=>array("User.archive=1","User.date_fin_emboche"=>$date)));
		$titre="Fin de contrat";
		$message="";
		foreach($users as $user)
		{
			$message=$message."\n Le contrat signé par Mr ".$user["User"]["name"]." sera expiré après un mois le $date .\n\n";
		}
		
		if($message!="")
		{
			App::uses('CakeEmail', 'Network/Email');
			$Email = new CakeEmail();
			$Email->to($mail);
			$Email->from('no-replay@2sdata.ma');
			$Email->subject($titre);
			$Email->send($message);
		}
		return 0;
	}
}
