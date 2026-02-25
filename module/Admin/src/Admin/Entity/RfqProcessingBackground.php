<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqProcessingBackground
 *
 * @ORM\Table(name="rfq_processing_background")
 * @ORM\Entity
 */
class RfqProcessingBackground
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
     * @var \DateTime
     *
     * @ORM\Column(name="date", type="datetime", nullable=true)
     */
    private $date;

    /**
     * @var boolean
     *
     * @ORM\Column(name="status", type="boolean", nullable=false)
     */
    private $status = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="step_errors", type="integer", nullable=false)
     */
    private $stepErrors = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="tentative", type="integer", nullable=false)
     */
    private $tentative = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="tentative_alert_mail", type="integer", nullable=false)
     */
    private $tentativeAlertMail = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkrfq", type="bigint", nullable=false)
     */
    private $idfkrfq;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfkuser", type="bigint", nullable=true)
     */
    private $idfkuser;

    /**
     * @var string
     *
     * @ORM\Column(name="rfq_data", type="text", length=65535, nullable=true)
     */
    private $rfqData;

    /**
     * @var boolean
     *
     * @ORM\Column(name="error", type="boolean", nullable=false)
     */
    private $error = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="error_details", type="text", length=65535, nullable=true)
     */
    private $errorDetails;

    /**
     * @var integer
     *
     * @ORM\Column(name="new_qte", type="integer", nullable=false)
     */
    private $newQte = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="type_operation", type="integer", nullable=false)
     */
    private $typeOperation = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_variante", type="boolean", nullable=false)
     */
    private $isVariante = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="rfq_parent", type="integer", nullable=true)
     */
    private $rfqParent;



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
     * Set date
     *
     * @param \DateTime $date
     *
     * @return RfqProcessingBackground
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return \DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set status
     *
     * @param boolean $status
     *
     * @return RfqProcessingBackground
     */
    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status
     *
     * @return boolean
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set stepErrors
     *
     * @param integer $stepErrors
     *
     * @return RfqProcessingBackground
     */
    public function setStepErrors($stepErrors)
    {
        $this->stepErrors = $stepErrors;

        return $this;
    }

    /**
     * Get stepErrors
     *
     * @return integer
     */
    public function getStepErrors()
    {
        return $this->stepErrors;
    }

    /**
     * Set tentative
     *
     * @param integer $tentative
     *
     * @return RfqProcessingBackground
     */
    public function setTentative($tentative)
    {
        $this->tentative = $tentative;

        return $this;
    }

    /**
     * Get tentative
     *
     * @return integer
     */
    public function getTentative()
    {
        return $this->tentative;
    }

    /**
     * Set tentativeAlertMail
     *
     * @param integer $tentativeAlertMail
     *
     * @return RfqProcessingBackground
     */
    public function setTentativeAlertMail($tentativeAlertMail)
    {
        $this->tentativeAlertMail = $tentativeAlertMail;

        return $this;
    }

    /**
     * Get tentativeAlertMail
     *
     * @return integer
     */
    public function getTentativeAlertMail()
    {
        return $this->tentativeAlertMail;
    }

    /**
     * Set idfkrfq
     *
     * @param integer $idfkrfq
     *
     * @return RfqProcessingBackground
     */
    public function setIdfkrfq($idfkrfq)
    {
        $this->idfkrfq = $idfkrfq;

        return $this;
    }

    /**
     * Get idfkrfq
     *
     * @return integer
     */
    public function getIdfkrfq()
    {
        return $this->idfkrfq;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return RfqProcessingBackground
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set rfqData
     *
     * @param string $rfqData
     *
     * @return RfqProcessingBackground
     */
    public function setRfqData($rfqData)
    {
        $this->rfqData = $rfqData;

        return $this;
    }

    /**
     * Get rfqData
     *
     * @return string
     */
    public function getRfqData()
    {
        return $this->rfqData;
    }

    /**
     * Set error
     *
     * @param boolean $error
     *
     * @return RfqProcessingBackground
     */
    public function setError($error)
    {
        $this->error = $error;

        return $this;
    }

    /**
     * Get error
     *
     * @return boolean
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Set errorDetails
     *
     * @param string $errorDetails
     *
     * @return RfqProcessingBackground
     */
    public function setErrorDetails($errorDetails)
    {
        $this->errorDetails = $errorDetails;

        return $this;
    }

    /**
     * Get errorDetails
     *
     * @return string
     */
    public function getErrorDetails()
    {
        return $this->errorDetails;
    }

    /**
     * Set newQte
     *
     * @param integer $newQte
     *
     * @return RfqProcessingBackground
     */
    public function setNewQte($newQte)
    {
        $this->newQte = $newQte;

        return $this;
    }

    /**
     * Get newQte
     *
     * @return integer
     */
    public function getNewQte()
    {
        return $this->newQte;
    }

    /**
     * Set typeOperation
     *
     * @param integer $typeOperation
     *
     * @return RfqProcessingBackground
     */
    public function setTypeOperation($typeOperation)
    {
        $this->typeOperation = $typeOperation;

        return $this;
    }

    /**
     * Get typeOperation
     *
     * @return integer
     */
    public function getTypeOperation()
    {
        return $this->typeOperation;
    }

    /**
     * Set isVariante
     *
     * @param boolean $isVariante
     *
     * @return RfqProcessingBackground
     */
    public function setIsVariante($isVariante)
    {
        $this->isVariante = $isVariante;

        return $this;
    }

    /**
     * Get isVariante
     *
     * @return boolean
     */
    public function getIsVariante()
    {
        return $this->isVariante;
    }

    /**
     * Set rfqParent
     *
     * @param integer $rfqParent
     *
     * @return RfqProcessingBackground
     */
    public function setRfqParent($rfqParent)
    {
        $this->rfqParent = $rfqParent;

        return $this;
    }

    /**
     * Get rfqParent
     *
     * @return integer
     */
    public function getRfqParent()
    {
        return $this->rfqParent;
    }
}
