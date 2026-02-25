<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdOffresQtesVars
 *
 * @ORM\Table(name="hd_offres_qtes_vars")
 * @ORM\Entity
 */
class HdOffresQtesVars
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
     * @var string
     *
     * @ORM\Column(name="pa", type="decimal", precision=10, scale=2, nullable=false)
     */
    private $pa = '0.00';

    /**
     * @var integer
     *
     * @ORM\Column(name="qte", type="integer", nullable=false)
     */
    private $qte = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idQteVar", type="bigint", nullable=false)
     */
    private $idqtevar;

    /**
     * @var integer
     *
     * @ORM\Column(name="idOffrePrix", type="bigint", nullable=false)
     */
    private $idoffreprix;

    /**
     * @var integer
     *
     * @ORM\Column(name="idDevis", type="bigint", nullable=false)
     */
    private $iddevis;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFrs", type="bigint", nullable=false)
     */
    private $idfrs;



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
     * Set pa
     *
     * @param string $pa
     *
     * @return HdOffresQtesVars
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
     * Set qte
     *
     * @param integer $qte
     *
     * @return HdOffresQtesVars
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
     * Set idqtevar
     *
     * @param integer $idqtevar
     *
     * @return HdOffresQtesVars
     */
    public function setIdqtevar($idqtevar)
    {
        $this->idqtevar = $idqtevar;

        return $this;
    }

    /**
     * Get idqtevar
     *
     * @return integer
     */
    public function getIdqtevar()
    {
        return $this->idqtevar;
    }

    /**
     * Set idoffreprix
     *
     * @param integer $idoffreprix
     *
     * @return HdOffresQtesVars
     */
    public function setIdoffreprix($idoffreprix)
    {
        $this->idoffreprix = $idoffreprix;

        return $this;
    }

    /**
     * Get idoffreprix
     *
     * @return integer
     */
    public function getIdoffreprix()
    {
        return $this->idoffreprix;
    }

    /**
     * Set iddevis
     *
     * @param integer $iddevis
     *
     * @return HdOffresQtesVars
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

    /**
     * Set idfrs
     *
     * @param integer $idfrs
     *
     * @return HdOffresQtesVars
     */
    public function setIdfrs($idfrs)
    {
        $this->idfrs = $idfrs;

        return $this;
    }

    /**
     * Get idfrs
     *
     * @return integer
     */
    public function getIdfrs()
    {
        return $this->idfrs;
    }
}
