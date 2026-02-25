<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfConfigCustomer
 *
 * @ORM\Table(name="pf_config_customer")
 * @ORM\Entity
 */
class PfConfigCustomer
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="pitstopfoldername", type="string", length=255, nullable=true)
     */
    private $pitstopfoldername;

    /**
     * @var string
     *
     * @ORM\Column(name="printfluxcustomername", type="string", length=255, nullable=true)
     */
    private $printfluxcustomername;

    /**
     * @var string
     *
     * @ORM\Column(name="hpfoldername", type="string", length=255, nullable=true)
     */
    private $hpfoldername;

    /**
     * @var string
     *
     * @ORM\Column(name="pnyfoldername", type="string", length=255, nullable=true)
     */
    private $pnyfoldername;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activesynchro", type="boolean", nullable=false)
     */
    private $activesynchro = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="activepitstop", type="boolean", nullable=false)
     */
    private $activepitstop = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="datelivraison", type="string", length=255, nullable=true)
     */
    private $datelivraison;

    /**
     * @var boolean
     *
     * @ORM\Column(name="activerecap", type="boolean", nullable=false)
     */
    private $activerecap = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="activeetiquete", type="boolean", nullable=false)
     */
    private $activeetiquete = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="activeemail", type="boolean", nullable=false)
     */
    private $activeemail = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="activeimpressionJob", type="boolean", nullable=false)
     */
    private $activeimpressionjob = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="activeimpressionJobTicket", type="boolean", nullable=false)
     */
    private $activeimpressionjobticket = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="intraprintcode", type="string", length=255, nullable=true)
     */
    private $intraprintcode;

    /**
     * @var string
     *
     * @ORM\Column(name="fab", type="string", length=255, nullable=true)
     */
    private $fab;

    /**
     * @var integer
     *
     * @ORM\Column(name="dateprint", type="integer", nullable=true)
     */
    private $dateprint;

    /**
     * @var integer
     *
     * @ORM\Column(name="datefaconnage", type="integer", nullable=true)
     */
    private $datefaconnage;

    /**
     * @var string
     *
     * @ORM\Column(name="machineprint", type="string", length=255, nullable=true)
     */
    private $machineprint;

    /**
     * @var string
     *
     * @ORM\Column(name="machinefaconnage", type="string", length=255, nullable=true)
     */
    private $machinefaconnage;

    /**
     * @var string
     *
     * @ORM\Column(name="cadenceprint", type="string", length=255, nullable=true)
     */
    private $cadenceprint;

    /**
     * @var string
     *
     * @ORM\Column(name="cadencefaconnage", type="string", length=255, nullable=true)
     */
    private $cadencefaconnage;



    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set pitstopfoldername
     *
     * @param string $pitstopfoldername
     *
     * @return PfConfigCustomer
     */
    public function setPitstopfoldername($pitstopfoldername)
    {
        $this->pitstopfoldername = $pitstopfoldername;

        return $this;
    }

    /**
     * Get pitstopfoldername
     *
     * @return string
     */
    public function getPitstopfoldername()
    {
        return $this->pitstopfoldername;
    }

    /**
     * Set printfluxcustomername
     *
     * @param string $printfluxcustomername
     *
     * @return PfConfigCustomer
     */
    public function setPrintfluxcustomername($printfluxcustomername)
    {
        $this->printfluxcustomername = $printfluxcustomername;

        return $this;
    }

    /**
     * Get printfluxcustomername
     *
     * @return string
     */
    public function getPrintfluxcustomername()
    {
        return $this->printfluxcustomername;
    }

    /**
     * Set hpfoldername
     *
     * @param string $hpfoldername
     *
     * @return PfConfigCustomer
     */
    public function setHpfoldername($hpfoldername)
    {
        $this->hpfoldername = $hpfoldername;

        return $this;
    }

    /**
     * Get hpfoldername
     *
     * @return string
     */
    public function getHpfoldername()
    {
        return $this->hpfoldername;
    }

    /**
     * Set pnyfoldername
     *
     * @param string $pnyfoldername
     *
     * @return PfConfigCustomer
     */
    public function setPnyfoldername($pnyfoldername)
    {
        $this->pnyfoldername = $pnyfoldername;

        return $this;
    }

    /**
     * Get pnyfoldername
     *
     * @return string
     */
    public function getPnyfoldername()
    {
        return $this->pnyfoldername;
    }

    /**
     * Set activesynchro
     *
     * @param boolean $activesynchro
     *
     * @return PfConfigCustomer
     */
    public function setActivesynchro($activesynchro)
    {
        $this->activesynchro = $activesynchro;

        return $this;
    }

    /**
     * Get activesynchro
     *
     * @return boolean
     */
    public function getActivesynchro()
    {
        return $this->activesynchro;
    }

    /**
     * Set activepitstop
     *
     * @param boolean $activepitstop
     *
     * @return PfConfigCustomer
     */
    public function setActivepitstop($activepitstop)
    {
        $this->activepitstop = $activepitstop;

        return $this;
    }

    /**
     * Get activepitstop
     *
     * @return boolean
     */
    public function getActivepitstop()
    {
        return $this->activepitstop;
    }

    /**
     * Set datelivraison
     *
     * @param string $datelivraison
     *
     * @return PfConfigCustomer
     */
    public function setDatelivraison($datelivraison)
    {
        $this->datelivraison = $datelivraison;

        return $this;
    }

    /**
     * Get datelivraison
     *
     * @return string
     */
    public function getDatelivraison()
    {
        return $this->datelivraison;
    }

    /**
     * Set activerecap
     *
     * @param boolean $activerecap
     *
     * @return PfConfigCustomer
     */
    public function setActiverecap($activerecap)
    {
        $this->activerecap = $activerecap;

        return $this;
    }

    /**
     * Get activerecap
     *
     * @return boolean
     */
    public function getActiverecap()
    {
        return $this->activerecap;
    }

    /**
     * Set activeetiquete
     *
     * @param boolean $activeetiquete
     *
     * @return PfConfigCustomer
     */
    public function setActiveetiquete($activeetiquete)
    {
        $this->activeetiquete = $activeetiquete;

        return $this;
    }

    /**
     * Get activeetiquete
     *
     * @return boolean
     */
    public function getActiveetiquete()
    {
        return $this->activeetiquete;
    }

    /**
     * Set activeemail
     *
     * @param boolean $activeemail
     *
     * @return PfConfigCustomer
     */
    public function setActiveemail($activeemail)
    {
        $this->activeemail = $activeemail;

        return $this;
    }

    /**
     * Get activeemail
     *
     * @return boolean
     */
    public function getActiveemail()
    {
        return $this->activeemail;
    }

    /**
     * Set activeimpressionjob
     *
     * @param boolean $activeimpressionjob
     *
     * @return PfConfigCustomer
     */
    public function setActiveimpressionjob($activeimpressionjob)
    {
        $this->activeimpressionjob = $activeimpressionjob;

        return $this;
    }

    /**
     * Get activeimpressionjob
     *
     * @return boolean
     */
    public function getActiveimpressionjob()
    {
        return $this->activeimpressionjob;
    }

    /**
     * Set activeimpressionjobticket
     *
     * @param boolean $activeimpressionjobticket
     *
     * @return PfConfigCustomer
     */
    public function setActiveimpressionjobticket($activeimpressionjobticket)
    {
        $this->activeimpressionjobticket = $activeimpressionjobticket;

        return $this;
    }

    /**
     * Get activeimpressionjobticket
     *
     * @return boolean
     */
    public function getActiveimpressionjobticket()
    {
        return $this->activeimpressionjobticket;
    }

    /**
     * Set intraprintcode
     *
     * @param string $intraprintcode
     *
     * @return PfConfigCustomer
     */
    public function setIntraprintcode($intraprintcode)
    {
        $this->intraprintcode = $intraprintcode;

        return $this;
    }

    /**
     * Get intraprintcode
     *
     * @return string
     */
    public function getIntraprintcode()
    {
        return $this->intraprintcode;
    }

    /**
     * Set fab
     *
     * @param string $fab
     *
     * @return PfConfigCustomer
     */
    public function setFab($fab)
    {
        $this->fab = $fab;

        return $this;
    }

    /**
     * Get fab
     *
     * @return string
     */
    public function getFab()
    {
        return $this->fab;
    }

    /**
     * Set dateprint
     *
     * @param integer $dateprint
     *
     * @return PfConfigCustomer
     */
    public function setDateprint($dateprint)
    {
        $this->dateprint = $dateprint;

        return $this;
    }

    /**
     * Get dateprint
     *
     * @return integer
     */
    public function getDateprint()
    {
        return $this->dateprint;
    }

    /**
     * Set datefaconnage
     *
     * @param integer $datefaconnage
     *
     * @return PfConfigCustomer
     */
    public function setDatefaconnage($datefaconnage)
    {
        $this->datefaconnage = $datefaconnage;

        return $this;
    }

    /**
     * Get datefaconnage
     *
     * @return integer
     */
    public function getDatefaconnage()
    {
        return $this->datefaconnage;
    }

    /**
     * Set machineprint
     *
     * @param string $machineprint
     *
     * @return PfConfigCustomer
     */
    public function setMachineprint($machineprint)
    {
        $this->machineprint = $machineprint;

        return $this;
    }

    /**
     * Get machineprint
     *
     * @return string
     */
    public function getMachineprint()
    {
        return $this->machineprint;
    }

    /**
     * Set machinefaconnage
     *
     * @param string $machinefaconnage
     *
     * @return PfConfigCustomer
     */
    public function setMachinefaconnage($machinefaconnage)
    {
        $this->machinefaconnage = $machinefaconnage;

        return $this;
    }

    /**
     * Get machinefaconnage
     *
     * @return string
     */
    public function getMachinefaconnage()
    {
        return $this->machinefaconnage;
    }

    /**
     * Set cadenceprint
     *
     * @param string $cadenceprint
     *
     * @return PfConfigCustomer
     */
    public function setCadenceprint($cadenceprint)
    {
        $this->cadenceprint = $cadenceprint;

        return $this;
    }

    /**
     * Get cadenceprint
     *
     * @return string
     */
    public function getCadenceprint()
    {
        return $this->cadenceprint;
    }

    /**
     * Set cadencefaconnage
     *
     * @param string $cadencefaconnage
     *
     * @return PfConfigCustomer
     */
    public function setCadencefaconnage($cadencefaconnage)
    {
        $this->cadencefaconnage = $cadencefaconnage;

        return $this;
    }

    /**
     * Get cadencefaconnage
     *
     * @return string
     */
    public function getCadencefaconnage()
    {
        return $this->cadencefaconnage;
    }
}
