<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RPiece
 *
 * @ORM\Table(name="r_piece", indexes={@ORM\Index(name="fk_r_piece_r_piece_state_idx", columns={"idfk_state"}), @ORM\Index(name="fk_r_piece_r_company1_idx", columns={"idfk_company"})})
 * @ORM\Entity
 */
class RPiece
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_piece", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idPiece;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_auto_relance", type="boolean", nullable=true)
     */
    private $isAutoRelance = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="num_piece", type="string", length=45, nullable=true)
     */
    private $numPiece;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creation_date", type="date", nullable=true)
     */
    private $creationDate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="deadline_date", type="date", nullable=true)
     */
    private $deadlineDate;

    /**
     * @var float
     *
     * @ORM\Column(name="debit_amount", type="float", precision=10, scale=0, nullable=true)
     */
    private $debitAmount;

    /**
     * @var float
     *
     * @ORM\Column(name="credit_amount", type="float", precision=10, scale=0, nullable=true)
     */
    private $creditAmount;

    /**
     * @var string
     *
     * @ORM\Column(name="order_ref", type="string", length=255, nullable=true)
     */
    private $orderRef;

    /**
     * @var string
     *
     * @ORM\Column(name="dossier_info", type="text", length=65535, nullable=true)
     */
    private $dossierInfo;

    /**
     * @var string
     *
     * @ORM\Column(name="bl_info", type="text", length=65535, nullable=true)
     */
    private $blInfo;

    /**
     * @var string
     *
     * @ORM\Column(name="type_piece", type="string", length=45, nullable=true)
     */
    private $typePiece;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_printed", type="boolean", nullable=false)
     */
    private $isPrinted = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="id_sage", type="bigint", nullable=true)
     */
    private $idSage;

    /**
     * @var string
     *
     * @ORM\Column(name="motif_quarantaine", type="string", length=255, nullable=true)
     */
    private $motifQuarantaine;

    /**
     * @var string
     *
     * @ORM\Column(name="comment_quarantaine", type="text", length=65535, nullable=true)
     */
    private $commentQuarantaine;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfk_customer", type="bigint", nullable=true)
     */
    private $idfkCustomer;

    /**
     * @var \Admin\Entity\RCompany
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RCompany")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_company", referencedColumnName="id")
     * })
     */
    private $idfkCompany;

    /**
     * @var \Admin\Entity\RPieceState
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RPieceState")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_state", referencedColumnName="id")
     * })
     */
    private $idfkState;



    /**
     * Get idPiece
     *
     * @return integer
     */
    public function getIdPiece()
    {
        return $this->idPiece;
    }

    /**
     * Set isAutoRelance
     *
     * @param boolean $isAutoRelance
     *
     * @return RPiece
     */
    public function setIsAutoRelance($isAutoRelance)
    {
        $this->isAutoRelance = $isAutoRelance;

        return $this;
    }

    /**
     * Get isAutoRelance
     *
     * @return boolean
     */
    public function getIsAutoRelance()
    {
        return $this->isAutoRelance;
    }

    /**
     * Set numPiece
     *
     * @param string $numPiece
     *
     * @return RPiece
     */
    public function setNumPiece($numPiece)
    {
        $this->numPiece = $numPiece;

        return $this;
    }

    /**
     * Get numPiece
     *
     * @return string
     */
    public function getNumPiece()
    {
        return $this->numPiece;
    }

    /**
     * Set creationDate
     *
     * @param \DateTime $creationDate
     *
     * @return RPiece
     */
    public function setCreationDate($creationDate)
    {
        $this->creationDate = $creationDate;

        return $this;
    }

    /**
     * Get creationDate
     *
     * @return \DateTime
     */
    public function getCreationDate()
    {
        return $this->creationDate;
    }

    /**
     * Set deadlineDate
     *
     * @param \DateTime $deadlineDate
     *
     * @return RPiece
     */
    public function setDeadlineDate($deadlineDate)
    {
        $this->deadlineDate = $deadlineDate;

        return $this;
    }

    /**
     * Get deadlineDate
     *
     * @return \DateTime
     */
    public function getDeadlineDate()
    {
        return $this->deadlineDate;
    }

    /**
     * Set debitAmount
     *
     * @param float $debitAmount
     *
     * @return RPiece
     */
    public function setDebitAmount($debitAmount)
    {
        $this->debitAmount = $debitAmount;

        return $this;
    }

    /**
     * Get debitAmount
     *
     * @return float
     */
    public function getDebitAmount()
    {
        return $this->debitAmount;
    }

    /**
     * Set creditAmount
     *
     * @param float $creditAmount
     *
     * @return RPiece
     */
    public function setCreditAmount($creditAmount)
    {
        $this->creditAmount = $creditAmount;

        return $this;
    }

    /**
     * Get creditAmount
     *
     * @return float
     */
    public function getCreditAmount()
    {
        return $this->creditAmount;
    }

    /**
     * Set orderRef
     *
     * @param string $orderRef
     *
     * @return RPiece
     */
    public function setOrderRef($orderRef)
    {
        $this->orderRef = $orderRef;

        return $this;
    }

    /**
     * Get orderRef
     *
     * @return string
     */
    public function getOrderRef()
    {
        return $this->orderRef;
    }

    /**
     * Set dossierInfo
     *
     * @param string $dossierInfo
     *
     * @return RPiece
     */
    public function setDossierInfo($dossierInfo)
    {
        $this->dossierInfo = $dossierInfo;

        return $this;
    }

    /**
     * Get dossierInfo
     *
     * @return string
     */
    public function getDossierInfo()
    {
        return $this->dossierInfo;
    }

    /**
     * Set blInfo
     *
     * @param string $blInfo
     *
     * @return RPiece
     */
    public function setBlInfo($blInfo)
    {
        $this->blInfo = $blInfo;

        return $this;
    }

    /**
     * Get blInfo
     *
     * @return string
     */
    public function getBlInfo()
    {
        return $this->blInfo;
    }

    /**
     * Set typePiece
     *
     * @param string $typePiece
     *
     * @return RPiece
     */
    public function setTypePiece($typePiece)
    {
        $this->typePiece = $typePiece;

        return $this;
    }

    /**
     * Get typePiece
     *
     * @return string
     */
    public function getTypePiece()
    {
        return $this->typePiece;
    }

    /**
     * Set isPrinted
     *
     * @param boolean $isPrinted
     *
     * @return RPiece
     */
    public function setIsPrinted($isPrinted)
    {
        $this->isPrinted = $isPrinted;

        return $this;
    }

    /**
     * Get isPrinted
     *
     * @return boolean
     */
    public function getIsPrinted()
    {
        return $this->isPrinted;
    }

    /**
     * Set idSage
     *
     * @param integer $idSage
     *
     * @return RPiece
     */
    public function setIdSage($idSage)
    {
        $this->idSage = $idSage;

        return $this;
    }

    /**
     * Get idSage
     *
     * @return integer
     */
    public function getIdSage()
    {
        return $this->idSage;
    }

    /**
     * Set motifQuarantaine
     *
     * @param string $motifQuarantaine
     *
     * @return RPiece
     */
    public function setMotifQuarantaine($motifQuarantaine)
    {
        $this->motifQuarantaine = $motifQuarantaine;

        return $this;
    }

    /**
     * Get motifQuarantaine
     *
     * @return string
     */
    public function getMotifQuarantaine()
    {
        return $this->motifQuarantaine;
    }

    /**
     * Set commentQuarantaine
     *
     * @param string $commentQuarantaine
     *
     * @return RPiece
     */
    public function setCommentQuarantaine($commentQuarantaine)
    {
        $this->commentQuarantaine = $commentQuarantaine;

        return $this;
    }

    /**
     * Get commentQuarantaine
     *
     * @return string
     */
    public function getCommentQuarantaine()
    {
        return $this->commentQuarantaine;
    }

    /**
     * Set idfkCustomer
     *
     * @param integer $idfkCustomer
     *
     * @return RPiece
     */
    public function setIdfkCustomer($idfkCustomer)
    {
        $this->idfkCustomer = $idfkCustomer;

        return $this;
    }

    /**
     * Get idfkCustomer
     *
     * @return integer
     */
    public function getIdfkCustomer()
    {
        return $this->idfkCustomer;
    }

    /**
     * Set idfkCompany
     *
     * @param \Admin\Entity\RCompany $idfkCompany
     *
     * @return RPiece
     */
    public function setIdfkCompany(\Admin\Entity\RCompany $idfkCompany = null)
    {
        $this->idfkCompany = $idfkCompany;

        return $this;
    }

    /**
     * Get idfkCompany
     *
     * @return \Admin\Entity\RCompany
     */
    public function getIdfkCompany()
    {
        return $this->idfkCompany;
    }

    /**
     * Set idfkState
     *
     * @param \Admin\Entity\RPieceState $idfkState
     *
     * @return RPiece
     */
    public function setIdfkState(\Admin\Entity\RPieceState $idfkState = null)
    {
        $this->idfkState = $idfkState;

        return $this;
    }

    /**
     * Get idfkState
     *
     * @return \Admin\Entity\RPieceState
     */
    public function getIdfkState()
    {
        return $this->idfkState;
    }
}
