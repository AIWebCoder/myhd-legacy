<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Component
 *
 * @ORM\Table(name="component", indexes={@ORM\Index(name="job_idJob", columns={"job_idJob"})})
 * @ORM\Entity
 */
class Component
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idComponent", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idcomponent;

    /**
     * @var integer
     *
     * @ORM\Column(name="NumElem", type="integer", nullable=true)
     */
    private $numelem;

    /**
     * @var string
     *
     * @ORM\Column(name="nameComponent", type="string", length=255, nullable=true)
     */
    private $namecomponent;

    /**
     * @var string
     *
     * @ORM\Column(name="poste", type="string", length=255, nullable=true)
     */
    private $poste;

    /**
     * @var string
     *
     * @ORM\Column(name="print", type="text", length=65535, nullable=true)
     */
    private $print;

    /**
     * @var string
     *
     * @ORM\Column(name="paper", type="text", length=65535, nullable=true)
     */
    private $paper;

    /**
     * @var string
     *
     * @ORM\Column(name="quantityFormatPrinting", type="text", length=65535, nullable=true)
     */
    private $quantityformatprinting;

    /**
     * @var string
     *
     * @ORM\Column(name="finishing", type="text", length=65535, nullable=true)
     */
    private $finishing;

    /**
     * @var string
     *
     * @ORM\Column(name="frontColorDesc", type="string", length=45, nullable=true)
     */
    private $frontcolordesc;

    /**
     * @var string
     *
     * @ORM\Column(name="backColorDesc", type="string", length=45, nullable=true)
     */
    private $backcolordesc;

    /**
     * @var string
     *
     * @ORM\Column(name="frontcolors", type="string", length=255, nullable=true)
     */
    private $frontcolors;

    /**
     * @var string
     *
     * @ORM\Column(name="backcolors", type="string", length=255, nullable=true)
     */
    private $backcolors;

    /**
     * @var integer
     *
     * @ORM\Column(name="ElmSupplierQtyCalage", type="integer", nullable=false)
     */
    private $elmsupplierqtycalage;

    /**
     * @var integer
     *
     * @ORM\Column(name="ElmSupplierQtyPasse", type="integer", nullable=false)
     */
    private $elmsupplierqtypasse;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="job_idJob", referencedColumnName="idJob")
     * })
     */
    private $jobjob;



    /**
     * Get idcomponent
     *
     * @return integer
     */
    public function getIdcomponent()
    {
        return $this->idcomponent;
    }

    /**
     * Set numelem
     *
     * @param integer $numelem
     *
     * @return Component
     */
    public function setNumelem($numelem)
    {
        $this->numelem = $numelem;

        return $this;
    }

    /**
     * Get numelem
     *
     * @return integer
     */
    public function getNumelem()
    {
        return $this->numelem;
    }

    /**
     * Set namecomponent
     *
     * @param string $namecomponent
     *
     * @return Component
     */
    public function setNamecomponent($namecomponent)
    {
        $this->namecomponent = $namecomponent;

        return $this;
    }

    /**
     * Get namecomponent
     *
     * @return string
     */
    public function getNamecomponent()
    {
        return $this->namecomponent;
    }

    /**
     * Set poste
     *
     * @param string $poste
     *
     * @return Component
     */
    public function setPoste($poste)
    {
        $this->poste = $poste;

        return $this;
    }

    /**
     * Get poste
     *
     * @return string
     */
    public function getPoste()
    {
        return $this->poste;
    }

    /**
     * Set print
     *
     * @param string $print
     *
     * @return Component
     */
    public function setPrint($print)
    {
        $this->print = $print;

        return $this;
    }

    /**
     * Get print
     *
     * @return string
     */
    public function getPrint()
    {
        return $this->print;
    }

    /**
     * Set paper
     *
     * @param string $paper
     *
     * @return Component
     */
    public function setPaper($paper)
    {
        $this->paper = $paper;

        return $this;
    }

    /**
     * Get paper
     *
     * @return string
     */
    public function getPaper()
    {
        return $this->paper;
    }

    /**
     * Set quantityformatprinting
     *
     * @param string $quantityformatprinting
     *
     * @return Component
     */
    public function setQuantityformatprinting($quantityformatprinting)
    {
        $this->quantityformatprinting = $quantityformatprinting;

        return $this;
    }

    /**
     * Get quantityformatprinting
     *
     * @return string
     */
    public function getQuantityformatprinting()
    {
        return $this->quantityformatprinting;
    }

    /**
     * Set finishing
     *
     * @param string $finishing
     *
     * @return Component
     */
    public function setFinishing($finishing)
    {
        $this->finishing = $finishing;

        return $this;
    }

    /**
     * Get finishing
     *
     * @return string
     */
    public function getFinishing()
    {
        return $this->finishing;
    }

    /**
     * Set frontcolordesc
     *
     * @param string $frontcolordesc
     *
     * @return Component
     */
    public function setFrontcolordesc($frontcolordesc)
    {
        $this->frontcolordesc = $frontcolordesc;

        return $this;
    }

    /**
     * Get frontcolordesc
     *
     * @return string
     */
    public function getFrontcolordesc()
    {
        return $this->frontcolordesc;
    }

    /**
     * Set backcolordesc
     *
     * @param string $backcolordesc
     *
     * @return Component
     */
    public function setBackcolordesc($backcolordesc)
    {
        $this->backcolordesc = $backcolordesc;

        return $this;
    }

    /**
     * Get backcolordesc
     *
     * @return string
     */
    public function getBackcolordesc()
    {
        return $this->backcolordesc;
    }

    /**
     * Set frontcolors
     *
     * @param string $frontcolors
     *
     * @return Component
     */
    public function setFrontcolors($frontcolors)
    {
        $this->frontcolors = $frontcolors;

        return $this;
    }

    /**
     * Get frontcolors
     *
     * @return string
     */
    public function getFrontcolors()
    {
        return $this->frontcolors;
    }

    /**
     * Set backcolors
     *
     * @param string $backcolors
     *
     * @return Component
     */
    public function setBackcolors($backcolors)
    {
        $this->backcolors = $backcolors;

        return $this;
    }

    /**
     * Get backcolors
     *
     * @return string
     */
    public function getBackcolors()
    {
        return $this->backcolors;
    }

    /**
     * Set elmsupplierqtycalage
     *
     * @param integer $elmsupplierqtycalage
     *
     * @return Component
     */
    public function setElmsupplierqtycalage($elmsupplierqtycalage)
    {
        $this->elmsupplierqtycalage = $elmsupplierqtycalage;

        return $this;
    }

    /**
     * Get elmsupplierqtycalage
     *
     * @return integer
     */
    public function getElmsupplierqtycalage()
    {
        return $this->elmsupplierqtycalage;
    }

    /**
     * Set elmsupplierqtypasse
     *
     * @param integer $elmsupplierqtypasse
     *
     * @return Component
     */
    public function setElmsupplierqtypasse($elmsupplierqtypasse)
    {
        $this->elmsupplierqtypasse = $elmsupplierqtypasse;

        return $this;
    }

    /**
     * Get elmsupplierqtypasse
     *
     * @return integer
     */
    public function getElmsupplierqtypasse()
    {
        return $this->elmsupplierqtypasse;
    }

    /**
     * Set jobjob
     *
     * @param \Admin\Entity\Job $jobjob
     *
     * @return Component
     */
    public function setJobjob(\Admin\Entity\Job $jobjob = null)
    {
        $this->jobjob = $jobjob;

        return $this;
    }

    /**
     * Get jobjob
     *
     * @return \Admin\Entity\Job
     */
    public function getJobjob()
    {
        return $this->jobjob;
    }
}
