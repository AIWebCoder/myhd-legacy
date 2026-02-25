<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * EasiCommande
 *
 * @ORM\Table(name="easi_commande", indexes={@ORM\Index(name="idFkJob", columns={"idFkJob"})})
 * @ORM\Entity
 */
class EasiCommande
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
     * @ORM\Column(name="commandeNumber", type="integer", nullable=true)
     */
    private $commandenumber;

    /**
     * @var string
     *
     * @ORM\Column(name="boutiqueName", type="text", length=65535, nullable=true)
     */
    private $boutiquename;

    /**
     * @var string
     *
     * @ORM\Column(name="enseigneName", type="string", length=255, nullable=true)
     */
    private $enseignename;

    /**
     * @var string
     *
     * @ORM\Column(name="clientName", type="text", length=65535, nullable=true)
     */
    private $clientname;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreation", type="datetime", nullable=true)
     */
    private $datecreation;

    /**
     * @var string
     *
     * @ORM\Column(name="clientEmail", type="string", length=255, nullable=true)
     */
    private $clientemail;

    /**
     * @var string
     *
     * @ORM\Column(name="productName", type="text", length=65535, nullable=true)
     */
    private $productname;

    /**
     * @var string
     *
     * @ORM\Column(name="productReference", type="string", length=255, nullable=true)
     */
    private $productreference;

    /**
     * @var string
     *
     * @ORM\Column(name="productDescription", type="text", length=65535, nullable=true)
     */
    private $productdescription;

    /**
     * @var integer
     *
     * @ORM\Column(name="commandeQuantite", type="integer", nullable=true)
     */
    private $commandequantite;

    /**
     * @var float
     *
     * @ORM\Column(name="commandePrix", type="float", precision=10, scale=0, nullable=true)
     */
    private $commandeprix;

    /**
     * @var float
     *
     * @ORM\Column(name="commandePrixRemise", type="float", precision=10, scale=0, nullable=true)
     */
    private $commandeprixremise = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="codeImputation", type="string", length=255, nullable=true)
     */
    private $codeimputation;

    /**
     * @var string
     *
     * @ORM\Column(name="comment", type="text", length=65535, nullable=true)
     */
    private $comment;

    /**
     * @var float
     *
     * @ORM\Column(name="prixLivraison", type="float", precision=10, scale=0, nullable=true)
     */
    private $prixlivraison;

    /**
     * @var string
     *
     * @ORM\Column(name="numBdcExterne", type="string", length=255, nullable=true)
     */
    private $numbdcexterne;

    /**
     * @var string
     *
     * @ORM\Column(name="numBonLivraison", type="string", length=255, nullable=true)
     */
    private $numbonlivraison;

    /**
     * @var string
     *
     * @ORM\Column(name="numFacture", type="string", length=255, nullable=true)
     */
    private $numfacture;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualSm", type="text", length=65535, nullable=true)
     */
    private $linkvisualsm;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualMd", type="text", length=65535, nullable=true)
     */
    private $linkvisualmd;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualLg", type="text", length=65535, nullable=true)
     */
    private $linkvisuallg;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualPdf", type="text", length=65535, nullable=true)
     */
    private $linkvisualpdf;

    /**
     * @var string
     *
     * @ORM\Column(name="linkVisualPdfBon", type="text", length=65535, nullable=true)
     */
    private $linkvisualpdfbon;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idFkJob", referencedColumnName="idJob")
     * })
     */
    private $idfkjob;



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
     * Set commandenumber
     *
     * @param integer $commandenumber
     *
     * @return EasiCommande
     */
    public function setCommandenumber($commandenumber)
    {
        $this->commandenumber = $commandenumber;

        return $this;
    }

    /**
     * Get commandenumber
     *
     * @return integer
     */
    public function getCommandenumber()
    {
        return $this->commandenumber;
    }

    /**
     * Set boutiquename
     *
     * @param string $boutiquename
     *
     * @return EasiCommande
     */
    public function setBoutiquename($boutiquename)
    {
        $this->boutiquename = $boutiquename;

        return $this;
    }

    /**
     * Get boutiquename
     *
     * @return string
     */
    public function getBoutiquename()
    {
        return $this->boutiquename;
    }

    /**
     * Set enseignename
     *
     * @param string $enseignename
     *
     * @return EasiCommande
     */
    public function setEnseignename($enseignename)
    {
        $this->enseignename = $enseignename;

        return $this;
    }

    /**
     * Get enseignename
     *
     * @return string
     */
    public function getEnseignename()
    {
        return $this->enseignename;
    }

    /**
     * Set clientname
     *
     * @param string $clientname
     *
     * @return EasiCommande
     */
    public function setClientname($clientname)
    {
        $this->clientname = $clientname;

        return $this;
    }

    /**
     * Get clientname
     *
     * @return string
     */
    public function getClientname()
    {
        return $this->clientname;
    }

    /**
     * Set datecreation
     *
     * @param \DateTime $datecreation
     *
     * @return EasiCommande
     */
    public function setDatecreation($datecreation)
    {
        $this->datecreation = $datecreation;

        return $this;
    }

    /**
     * Get datecreation
     *
     * @return \DateTime
     */
    public function getDatecreation()
    {
        return $this->datecreation;
    }

    /**
     * Set clientemail
     *
     * @param string $clientemail
     *
     * @return EasiCommande
     */
    public function setClientemail($clientemail)
    {
        $this->clientemail = $clientemail;

        return $this;
    }

    /**
     * Get clientemail
     *
     * @return string
     */
    public function getClientemail()
    {
        return $this->clientemail;
    }

    /**
     * Set productname
     *
     * @param string $productname
     *
     * @return EasiCommande
     */
    public function setProductname($productname)
    {
        $this->productname = $productname;

        return $this;
    }

    /**
     * Get productname
     *
     * @return string
     */
    public function getProductname()
    {
        return $this->productname;
    }

    /**
     * Set productreference
     *
     * @param string $productreference
     *
     * @return EasiCommande
     */
    public function setProductreference($productreference)
    {
        $this->productreference = $productreference;

        return $this;
    }

    /**
     * Get productreference
     *
     * @return string
     */
    public function getProductreference()
    {
        return $this->productreference;
    }

    /**
     * Set productdescription
     *
     * @param string $productdescription
     *
     * @return EasiCommande
     */
    public function setProductdescription($productdescription)
    {
        $this->productdescription = $productdescription;

        return $this;
    }

    /**
     * Get productdescription
     *
     * @return string
     */
    public function getProductdescription()
    {
        return $this->productdescription;
    }

    /**
     * Set commandequantite
     *
     * @param integer $commandequantite
     *
     * @return EasiCommande
     */
    public function setCommandequantite($commandequantite)
    {
        $this->commandequantite = $commandequantite;

        return $this;
    }

    /**
     * Get commandequantite
     *
     * @return integer
     */
    public function getCommandequantite()
    {
        return $this->commandequantite;
    }

    /**
     * Set commandeprix
     *
     * @param float $commandeprix
     *
     * @return EasiCommande
     */
    public function setCommandeprix($commandeprix)
    {
        $this->commandeprix = $commandeprix;

        return $this;
    }

    /**
     * Get commandeprix
     *
     * @return float
     */
    public function getCommandeprix()
    {
        return $this->commandeprix;
    }

    /**
     * Set commandeprixremise
     *
     * @param float $commandeprixremise
     *
     * @return EasiCommande
     */
    public function setCommandeprixremise($commandeprixremise)
    {
        $this->commandeprixremise = $commandeprixremise;

        return $this;
    }

    /**
     * Get commandeprixremise
     *
     * @return float
     */
    public function getCommandeprixremise()
    {
        return $this->commandeprixremise;
    }

    /**
     * Set codeimputation
     *
     * @param string $codeimputation
     *
     * @return EasiCommande
     */
    public function setCodeimputation($codeimputation)
    {
        $this->codeimputation = $codeimputation;

        return $this;
    }

    /**
     * Get codeimputation
     *
     * @return string
     */
    public function getCodeimputation()
    {
        return $this->codeimputation;
    }

    /**
     * Set comment
     *
     * @param string $comment
     *
     * @return EasiCommande
     */
    public function setComment($comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Get comment
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Set prixlivraison
     *
     * @param float $prixlivraison
     *
     * @return EasiCommande
     */
    public function setPrixlivraison($prixlivraison)
    {
        $this->prixlivraison = $prixlivraison;

        return $this;
    }

    /**
     * Get prixlivraison
     *
     * @return float
     */
    public function getPrixlivraison()
    {
        return $this->prixlivraison;
    }

    /**
     * Set numbdcexterne
     *
     * @param string $numbdcexterne
     *
     * @return EasiCommande
     */
    public function setNumbdcexterne($numbdcexterne)
    {
        $this->numbdcexterne = $numbdcexterne;

        return $this;
    }

    /**
     * Get numbdcexterne
     *
     * @return string
     */
    public function getNumbdcexterne()
    {
        return $this->numbdcexterne;
    }

    /**
     * Set numbonlivraison
     *
     * @param string $numbonlivraison
     *
     * @return EasiCommande
     */
    public function setNumbonlivraison($numbonlivraison)
    {
        $this->numbonlivraison = $numbonlivraison;

        return $this;
    }

    /**
     * Get numbonlivraison
     *
     * @return string
     */
    public function getNumbonlivraison()
    {
        return $this->numbonlivraison;
    }

    /**
     * Set numfacture
     *
     * @param string $numfacture
     *
     * @return EasiCommande
     */
    public function setNumfacture($numfacture)
    {
        $this->numfacture = $numfacture;

        return $this;
    }

    /**
     * Get numfacture
     *
     * @return string
     */
    public function getNumfacture()
    {
        return $this->numfacture;
    }

    /**
     * Set linkvisualsm
     *
     * @param string $linkvisualsm
     *
     * @return EasiCommande
     */
    public function setLinkvisualsm($linkvisualsm)
    {
        $this->linkvisualsm = $linkvisualsm;

        return $this;
    }

    /**
     * Get linkvisualsm
     *
     * @return string
     */
    public function getLinkvisualsm()
    {
        return $this->linkvisualsm;
    }

    /**
     * Set linkvisualmd
     *
     * @param string $linkvisualmd
     *
     * @return EasiCommande
     */
    public function setLinkvisualmd($linkvisualmd)
    {
        $this->linkvisualmd = $linkvisualmd;

        return $this;
    }

    /**
     * Get linkvisualmd
     *
     * @return string
     */
    public function getLinkvisualmd()
    {
        return $this->linkvisualmd;
    }

    /**
     * Set linkvisuallg
     *
     * @param string $linkvisuallg
     *
     * @return EasiCommande
     */
    public function setLinkvisuallg($linkvisuallg)
    {
        $this->linkvisuallg = $linkvisuallg;

        return $this;
    }

    /**
     * Get linkvisuallg
     *
     * @return string
     */
    public function getLinkvisuallg()
    {
        return $this->linkvisuallg;
    }

    /**
     * Set linkvisualpdf
     *
     * @param string $linkvisualpdf
     *
     * @return EasiCommande
     */
    public function setLinkvisualpdf($linkvisualpdf)
    {
        $this->linkvisualpdf = $linkvisualpdf;

        return $this;
    }

    /**
     * Get linkvisualpdf
     *
     * @return string
     */
    public function getLinkvisualpdf()
    {
        return $this->linkvisualpdf;
    }

    /**
     * Set linkvisualpdfbon
     *
     * @param string $linkvisualpdfbon
     *
     * @return EasiCommande
     */
    public function setLinkvisualpdfbon($linkvisualpdfbon)
    {
        $this->linkvisualpdfbon = $linkvisualpdfbon;

        return $this;
    }

    /**
     * Get linkvisualpdfbon
     *
     * @return string
     */
    public function getLinkvisualpdfbon()
    {
        return $this->linkvisualpdfbon;
    }

    /**
     * Set idfkjob
     *
     * @param \Admin\Entity\Job $idfkjob
     *
     * @return EasiCommande
     */
    public function setIdfkjob(\Admin\Entity\Job $idfkjob = null)
    {
        $this->idfkjob = $idfkjob;

        return $this;
    }

    /**
     * Get idfkjob
     *
     * @return \Admin\Entity\Job
     */
    public function getIdfkjob()
    {
        return $this->idfkjob;
    }
}
