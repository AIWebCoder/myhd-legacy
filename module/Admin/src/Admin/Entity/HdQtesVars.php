<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdQtesVars
 *
 * @ORM\Table(name="hd_qtes_vars")
 * @ORM\Entity
 */
class HdQtesVars
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="qte", type="integer", nullable=false)
     */
    private $qte;

    /**
     * @var string
     *
     * @ORM\Column(name="pa", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $pa = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="pv", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $pv = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="pao", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $pao = '0.00';

    /**
     * @var boolean
     *
     * @ORM\Column(name="etatAcceptClient", type="boolean", nullable=false)
     */
    private $etatacceptclient = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idDevis", type="bigint", nullable=false)
     */
    private $iddevis;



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
     * Set qte
     *
     * @param integer $qte
     *
     * @return HdQtesVars
     */
    public function setQte($qte)
    {
        $this->qte = $qte;

        return $this;
    }

    /**
     * Get qte
     *
     * @return integer
     */
    public function getQte()
    {
        return $this->qte;
    }

    /**
     * Set pa
     *
     * @param string $pa
     *
     * @return HdQtesVars
     */
    public function setPa($pa)
    {
        $this->pa = $pa;

        return $this;
    }

    /**
     * Get pa
     *
     * @return string
     */
    public function getPa()
    {
        return $this->pa;
    }

    /**
     * Set pv
     *
     * @param string $pv
     *
     * @return HdQtesVars
     */
    public function setPv($pv)
    {
        $this->pv = $pv;

        return $this;
    }

    /**
     * Get pv
     *
     * @return string
     */
    public function getPv()
    {
        return $this->pv;
    }

    /**
     * Set pao
     *
     * @param string $pao
     *
     * @return HdQtesVars
     */
    public function setPao($pao)
    {
        $this->pao = $pao;

        return $this;
    }

    /**
     * Get pao
     *
     * @return string
     */
    public function getPao()
    {
        return $this->pao;
    }

    /**
     * Set etatacceptclient
     *
     * @param boolean $etatacceptclient
     *
     * @return HdQtesVars
     */
    public function setEtatacceptclient($etatacceptclient)
    {
        $this->etatacceptclient = $etatacceptclient;

        return $this;
    }

    /**
     * Get etatacceptclient
     *
     * @return boolean
     */
    public function getEtatacceptclient()
    {
        return $this->etatacceptclient;
    }

    /**
     * Set iddevis
     *
     * @param integer $iddevis
     *
     * @return HdQtesVars
     */
    public function setIddevis($iddevis)
    {
        $this->iddevis = $iddevis;

        return $this;
    }

    /**
     * Get iddevis
     *
     * @return integer
     */
    public function getIddevis()
    {
        return $this->iddevis;
    }
}
