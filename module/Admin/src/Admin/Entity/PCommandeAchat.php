<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PCommandeAchat
 *
 * @ORM\Table(name="p_commande_achat", indexes={@ORM\Index(name="fk_p_commande_p_fournisseur1_idx", columns={"id_supplier"})})
 * @ORM\Entity
 */
class PCommandeAchat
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
     * @var \DateTime
     *
     * @ORM\Column(name="date_creation", type="datetime", nullable=true)
     */
    private $dateCreation;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date_livraison", type="datetime", nullable=true)
     */
    private $dateLivraison;

    /**
     * @var string
     *
     * @ORM\Column(name="etat", type="string", length=45, nullable=true)
     */
    private $etat;

    /**
     * @var string
     *
     * @ORM\Column(name="produit", type="string", length=45, nullable=true)
     */
    private $produit;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="prix", type="decimal", precision=10, scale=2, nullable=true)
     */
    private $prix;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_NUMERO", type="string", length=245, nullable=true)
     */
    private $aceNumero;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_DATECRE", type="string", length=255, nullable=true)
     */
    private $aceDatecre;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_ACHETEUR", type="string", length=255, nullable=true)
     */
    private $aceAcheteur;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_REFERENCE", type="string", length=255, nullable=true)
     */
    private $aceReference;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_DATELIV", type="string", length=255, nullable=true)
     */
    private $aceDateliv;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_CONTACT", type="string", length=255, nullable=true)
     */
    private $aceContact;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_ADR1", type="string", length=255, nullable=true)
     */
    private $aceAdr1;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_ADR2", type="string", length=255, nullable=true)
     */
    private $aceAdr2;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_CPOSTAL", type="string", length=255, nullable=true)
     */
    private $aceCpostal;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_VILLE", type="string", length=255, nullable=true)
     */
    private $aceVille;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_NOM_CLIENT", type="string", length=255, nullable=true)
     */
    private $aceNomClient;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_EMAIL", type="string", length=255, nullable=true)
     */
    private $aceEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_QTECOM", type="string", length=255, nullable=true)
     */
    private $aclQtecom;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_PRIXTOTAL", type="string", length=255, nullable=true)
     */
    private $aclPrixtotal;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_PRIXUV", type="string", length=255, nullable=true)
     */
    private $aclPrixuv;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_DESIGNATION", type="string", length=255, nullable=true)
     */
    private $aclDesignation;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_NDOSSIER", type="string", length=255, nullable=true)
     */
    private $aclNdossier;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_NUM_ELEMENT", type="string", length=255, nullable=true)
     */
    private $aclNumElement;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_LIB_ELEMENT", type="string", length=255, nullable=true)
     */
    private $aclLibElement;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_UVENTE", type="string", length=255, nullable=true)
     */
    private $aclUvente;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_NUM_DEVIS", type="string", length=255, nullable=true)
     */
    private $aceNumDevis;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_DATE_DEVIS", type="string", length=255, nullable=true)
     */
    private $aceDateDevis;

    /**
     * @var string
     *
     * @ORM\Column(name="observation", type="text", length=65535, nullable=true)
     */
    private $observation;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_TYPE", type="string", length=255, nullable=true)
     */
    private $aclType;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_CRAPIDE", type="string", length=255, nullable=true)
     */
    private $aclCrapide;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_FAM_PAP", type="string", length=255, nullable=true)
     */
    private $aclFamPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_TYP_PAP", type="string", length=255, nullable=true)
     */
    private $aclTypPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_COUL_PAP", type="string", length=255, nullable=true)
     */
    private $aclCoulPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_GRAM_PAP", type="string", length=255, nullable=true)
     */
    private $aclGramPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_FX_PAP", type="string", length=255, nullable=true)
     */
    private $aclFxPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_CARTICLE", type="string", length=255, nullable=true)
     */
    private $aclCarticle;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_FY_PAP", type="string", length=255, nullable=true)
     */
    private $aclFyPap;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_CODETVA", type="string", length=255, nullable=true)
     */
    private $aclCodetva;

    /**
     * @var string
     *
     * @ORM\Column(name="ACL_DATELIV", type="string", length=255, nullable=true)
     */
    private $aclDateliv;

    /**
     * @var string
     *
     * @ORM\Column(name="ACE_CAUX", type="string", length=255, nullable=true)
     */
    private $aceCaux;

    /**
     * @var \Admin\Entity\Supplier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Supplier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_supplier", referencedColumnName="id")
     * })
     */
    private $idSupplier;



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
     * Set dateCreation
     *
     * @param \DateTime $dateCreation
     *
     * @return PCommandeAchat
     */
    public function setDateCreation($dateCreation)
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * Get dateCreation
     *
     * @return \DateTime
     */
    public function getDateCreation()
    {
        return $this->dateCreation;
    }

    /**
     * Set dateLivraison
     *
     * @param \DateTime $dateLivraison
     *
     * @return PCommandeAchat
     */
    public function setDateLivraison($dateLivraison)
    {
        $this->dateLivraison = $dateLivraison;

        return $this;
    }

    /**
     * Get dateLivraison
     *
     * @return \DateTime
     */
    public function getDateLivraison()
    {
        return $this->dateLivraison;
    }

    /**
     * Set etat
     *
     * @param string $etat
     *
     * @return PCommandeAchat
     */
    public function setEtat($etat)
    {
        $this->etat = $etat;

        return $this;
    }

    /**
     * Get etat
     *
     * @return string
     */
    public function getEtat()
    {
        return $this->etat;
    }

    /**
     * Set produit
     *
     * @param string $produit
     *
     * @return PCommandeAchat
     */
    public function setProduit($produit)
    {
        $this->produit = $produit;

        return $this;
    }

    /**
     * Get produit
     *
     * @return string
     */
    public function getProduit()
    {
        return $this->produit;
    }

    /**
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return PCommandeAchat
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return integer
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set prix
     *
     * @param string $prix
     *
     * @return PCommandeAchat
     */
    public function setPrix($prix)
    {
        $this->prix = $prix;

        return $this;
    }

    /**
     * Get prix
     *
     * @return string
     */
    public function getPrix()
    {
        return $this->prix;
    }

    /**
     * Set aceNumero
     *
     * @param string $aceNumero
     *
     * @return PCommandeAchat
     */
    public function setAceNumero($aceNumero)
    {
        $this->aceNumero = $aceNumero;

        return $this;
    }

    /**
     * Get aceNumero
     *
     * @return string
     */
    public function getAceNumero()
    {
        return $this->aceNumero;
    }

    /**
     * Set aceDatecre
     *
     * @param string $aceDatecre
     *
     * @return PCommandeAchat
     */
    public function setAceDatecre($aceDatecre)
    {
        $this->aceDatecre = $aceDatecre;

        return $this;
    }

    /**
     * Get aceDatecre
     *
     * @return string
     */
    public function getAceDatecre()
    {
        return $this->aceDatecre;
    }

    /**
     * Set aceAcheteur
     *
     * @param string $aceAcheteur
     *
     * @return PCommandeAchat
     */
    public function setAceAcheteur($aceAcheteur)
    {
        $this->aceAcheteur = $aceAcheteur;

        return $this;
    }

    /**
     * Get aceAcheteur
     *
     * @return string
     */
    public function getAceAcheteur()
    {
        return $this->aceAcheteur;
    }

    /**
     * Set aceReference
     *
     * @param string $aceReference
     *
     * @return PCommandeAchat
     */
    public function setAceReference($aceReference)
    {
        $this->aceReference = $aceReference;

        return $this;
    }

    /**
     * Get aceReference
     *
     * @return string
     */
    public function getAceReference()
    {
        return $this->aceReference;
    }

    /**
     * Set aceDateliv
     *
     * @param string $aceDateliv
     *
     * @return PCommandeAchat
     */
    public function setAceDateliv($aceDateliv)
    {
        $this->aceDateliv = $aceDateliv;

        return $this;
    }

    /**
     * Get aceDateliv
     *
     * @return string
     */
    public function getAceDateliv()
    {
        return $this->aceDateliv;
    }

    /**
     * Set aceContact
     *
     * @param string $aceContact
     *
     * @return PCommandeAchat
     */
    public function setAceContact($aceContact)
    {
        $this->aceContact = $aceContact;

        return $this;
    }

    /**
     * Get aceContact
     *
     * @return string
     */
    public function getAceContact()
    {
        return $this->aceContact;
    }

    /**
     * Set aceAdr1
     *
     * @param string $aceAdr1
     *
     * @return PCommandeAchat
     */
    public function setAceAdr1($aceAdr1)
    {
        $this->aceAdr1 = $aceAdr1;

        return $this;
    }

    /**
     * Get aceAdr1
     *
     * @return string
     */
    public function getAceAdr1()
    {
        return $this->aceAdr1;
    }

    /**
     * Set aceAdr2
     *
     * @param string $aceAdr2
     *
     * @return PCommandeAchat
     */
    public function setAceAdr2($aceAdr2)
    {
        $this->aceAdr2 = $aceAdr2;

        return $this;
    }

    /**
     * Get aceAdr2
     *
     * @return string
     */
    public function getAceAdr2()
    {
        return $this->aceAdr2;
    }

    /**
     * Set aceCpostal
     *
     * @param string $aceCpostal
     *
     * @return PCommandeAchat
     */
    public function setAceCpostal($aceCpostal)
    {
        $this->aceCpostal = $aceCpostal;

        return $this;
    }

    /**
     * Get aceCpostal
     *
     * @return string
     */
    public function getAceCpostal()
    {
        return $this->aceCpostal;
    }

    /**
     * Set aceVille
     *
     * @param string $aceVille
     *
     * @return PCommandeAchat
     */
    public function setAceVille($aceVille)
    {
        $this->aceVille = $aceVille;

        return $this;
    }

    /**
     * Get aceVille
     *
     * @return string
     */
    public function getAceVille()
    {
        return $this->aceVille;
    }

    /**
     * Set aceNomClient
     *
     * @param string $aceNomClient
     *
     * @return PCommandeAchat
     */
    public function setAceNomClient($aceNomClient)
    {
        $this->aceNomClient = $aceNomClient;

        return $this;
    }

    /**
     * Get aceNomClient
     *
     * @return string
     */
    public function getAceNomClient()
    {
        return $this->aceNomClient;
    }

    /**
     * Set aceEmail
     *
     * @param string $aceEmail
     *
     * @return PCommandeAchat
     */
    public function setAceEmail($aceEmail)
    {
        $this->aceEmail = $aceEmail;

        return $this;
    }

    /**
     * Get aceEmail
     *
     * @return string
     */
    public function getAceEmail()
    {
        return $this->aceEmail;
    }

    /**
     * Set aclQtecom
     *
     * @param string $aclQtecom
     *
     * @return PCommandeAchat
     */
    public function setAclQtecom($aclQtecom)
    {
        $this->aclQtecom = $aclQtecom;

        return $this;
    }

    /**
     * Get aclQtecom
     *
     * @return string
     */
    public function getAclQtecom()
    {
        return $this->aclQtecom;
    }

    /**
     * Set aclPrixtotal
     *
     * @param string $aclPrixtotal
     *
     * @return PCommandeAchat
     */
    public function setAclPrixtotal($aclPrixtotal)
    {
        $this->aclPrixtotal = $aclPrixtotal;

        return $this;
    }

    /**
     * Get aclPrixtotal
     *
     * @return string
     */
    public function getAclPrixtotal()
    {
        return $this->aclPrixtotal;
    }

    /**
     * Set aclPrixuv
     *
     * @param string $aclPrixuv
     *
     * @return PCommandeAchat
     */
    public function setAclPrixuv($aclPrixuv)
    {
        $this->aclPrixuv = $aclPrixuv;

        return $this;
    }

    /**
     * Get aclPrixuv
     *
     * @return string
     */
    public function getAclPrixuv()
    {
        return $this->aclPrixuv;
    }

    /**
     * Set aclDesignation
     *
     * @param string $aclDesignation
     *
     * @return PCommandeAchat
     */
    public function setAclDesignation($aclDesignation)
    {
        $this->aclDesignation = $aclDesignation;

        return $this;
    }

    /**
     * Get aclDesignation
     *
     * @return string
     */
    public function getAclDesignation()
    {
        return $this->aclDesignation;
    }

    /**
     * Set aclNdossier
     *
     * @param string $aclNdossier
     *
     * @return PCommandeAchat
     */
    public function setAclNdossier($aclNdossier)
    {
        $this->aclNdossier = $aclNdossier;

        return $this;
    }

    /**
     * Get aclNdossier
     *
     * @return string
     */
    public function getAclNdossier()
    {
        return $this->aclNdossier;
    }

    /**
     * Set aclNumElement
     *
     * @param string $aclNumElement
     *
     * @return PCommandeAchat
     */
    public function setAclNumElement($aclNumElement)
    {
        $this->aclNumElement = $aclNumElement;

        return $this;
    }

    /**
     * Get aclNumElement
     *
     * @return string
     */
    public function getAclNumElement()
    {
        return $this->aclNumElement;
    }

    /**
     * Set aclLibElement
     *
     * @param string $aclLibElement
     *
     * @return PCommandeAchat
     */
    public function setAclLibElement($aclLibElement)
    {
        $this->aclLibElement = $aclLibElement;

        return $this;
    }

    /**
     * Get aclLibElement
     *
     * @return string
     */
    public function getAclLibElement()
    {
        return $this->aclLibElement;
    }

    /**
     * Set aclUvente
     *
     * @param string $aclUvente
     *
     * @return PCommandeAchat
     */
    public function setAclUvente($aclUvente)
    {
        $this->aclUvente = $aclUvente;

        return $this;
    }

    /**
     * Get aclUvente
     *
     * @return string
     */
    public function getAclUvente()
    {
        return $this->aclUvente;
    }

    /**
     * Set aceNumDevis
     *
     * @param string $aceNumDevis
     *
     * @return PCommandeAchat
     */
    public function setAceNumDevis($aceNumDevis)
    {
        $this->aceNumDevis = $aceNumDevis;

        return $this;
    }

    /**
     * Get aceNumDevis
     *
     * @return string
     */
    public function getAceNumDevis()
    {
        return $this->aceNumDevis;
    }

    /**
     * Set aceDateDevis
     *
     * @param string $aceDateDevis
     *
     * @return PCommandeAchat
     */
    public function setAceDateDevis($aceDateDevis)
    {
        $this->aceDateDevis = $aceDateDevis;

        return $this;
    }

    /**
     * Get aceDateDevis
     *
     * @return string
     */
    public function getAceDateDevis()
    {
        return $this->aceDateDevis;
    }

    /**
     * Set observation
     *
     * @param string $observation
     *
     * @return PCommandeAchat
     */
    public function setObservation($observation)
    {
        $this->observation = $observation;

        return $this;
    }

    /**
     * Get observation
     *
     * @return string
     */
    public function getObservation()
    {
        return $this->observation;
    }

    /**
     * Set aclType
     *
     * @param string $aclType
     *
     * @return PCommandeAchat
     */
    public function setAclType($aclType)
    {
        $this->aclType = $aclType;

        return $this;
    }

    /**
     * Get aclType
     *
     * @return string
     */
    public function getAclType()
    {
        return $this->aclType;
    }

    /**
     * Set aclCrapide
     *
     * @param string $aclCrapide
     *
     * @return PCommandeAchat
     */
    public function setAclCrapide($aclCrapide)
    {
        $this->aclCrapide = $aclCrapide;

        return $this;
    }

    /**
     * Get aclCrapide
     *
     * @return string
     */
    public function getAclCrapide()
    {
        return $this->aclCrapide;
    }

    /**
     * Set aclFamPap
     *
     * @param string $aclFamPap
     *
     * @return PCommandeAchat
     */
    public function setAclFamPap($aclFamPap)
    {
        $this->aclFamPap = $aclFamPap;

        return $this;
    }

    /**
     * Get aclFamPap
     *
     * @return string
     */
    public function getAclFamPap()
    {
        return $this->aclFamPap;
    }

    /**
     * Set aclTypPap
     *
     * @param string $aclTypPap
     *
     * @return PCommandeAchat
     */
    public function setAclTypPap($aclTypPap)
    {
        $this->aclTypPap = $aclTypPap;

        return $this;
    }

    /**
     * Get aclTypPap
     *
     * @return string
     */
    public function getAclTypPap()
    {
        return $this->aclTypPap;
    }

    /**
     * Set aclCoulPap
     *
     * @param string $aclCoulPap
     *
     * @return PCommandeAchat
     */
    public function setAclCoulPap($aclCoulPap)
    {
        $this->aclCoulPap = $aclCoulPap;

        return $this;
    }

    /**
     * Get aclCoulPap
     *
     * @return string
     */
    public function getAclCoulPap()
    {
        return $this->aclCoulPap;
    }

    /**
     * Set aclGramPap
     *
     * @param string $aclGramPap
     *
     * @return PCommandeAchat
     */
    public function setAclGramPap($aclGramPap)
    {
        $this->aclGramPap = $aclGramPap;

        return $this;
    }

    /**
     * Get aclGramPap
     *
     * @return string
     */
    public function getAclGramPap()
    {
        return $this->aclGramPap;
    }

    /**
     * Set aclFxPap
     *
     * @param string $aclFxPap
     *
     * @return PCommandeAchat
     */
    public function setAclFxPap($aclFxPap)
    {
        $this->aclFxPap = $aclFxPap;

        return $this;
    }

    /**
     * Get aclFxPap
     *
     * @return string
     */
    public function getAclFxPap()
    {
        return $this->aclFxPap;
    }

    /**
     * Set aclCarticle
     *
     * @param string $aclCarticle
     *
     * @return PCommandeAchat
     */
    public function setAclCarticle($aclCarticle)
    {
        $this->aclCarticle = $aclCarticle;

        return $this;
    }

    /**
     * Get aclCarticle
     *
     * @return string
     */
    public function getAclCarticle()
    {
        return $this->aclCarticle;
    }

    /**
     * Set aclFyPap
     *
     * @param string $aclFyPap
     *
     * @return PCommandeAchat
     */
    public function setAclFyPap($aclFyPap)
    {
        $this->aclFyPap = $aclFyPap;

        return $this;
    }

    /**
     * Get aclFyPap
     *
     * @return string
     */
    public function getAclFyPap()
    {
        return $this->aclFyPap;
    }

    /**
     * Set aclCodetva
     *
     * @param string $aclCodetva
     *
     * @return PCommandeAchat
     */
    public function setAclCodetva($aclCodetva)
    {
        $this->aclCodetva = $aclCodetva;

        return $this;
    }

    /**
     * Get aclCodetva
     *
     * @return string
     */
    public function getAclCodetva()
    {
        return $this->aclCodetva;
    }

    /**
     * Set aclDateliv
     *
     * @param string $aclDateliv
     *
     * @return PCommandeAchat
     */
    public function setAclDateliv($aclDateliv)
    {
        $this->aclDateliv = $aclDateliv;

        return $this;
    }

    /**
     * Get aclDateliv
     *
     * @return string
     */
    public function getAclDateliv()
    {
        return $this->aclDateliv;
    }

    /**
     * Set aceCaux
     *
     * @param string $aceCaux
     *
     * @return PCommandeAchat
     */
    public function setAceCaux($aceCaux)
    {
        $this->aceCaux = $aceCaux;

        return $this;
    }

    /**
     * Get aceCaux
     *
     * @return string
     */
    public function getAceCaux()
    {
        return $this->aceCaux;
    }

    /**
     * Set idSupplier
     *
     * @param \Admin\Entity\Supplier $idSupplier
     *
     * @return PCommandeAchat
     */
    public function setIdSupplier(\Admin\Entity\Supplier $idSupplier = null)
    {
        $this->idSupplier = $idSupplier;

        return $this;
    }

    /**
     * Get idSupplier
     *
     * @return \Admin\Entity\Supplier
     */
    public function getIdSupplier()
    {
        return $this->idSupplier;
    }
}
