<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqEstimateWordLetterTemplate
 *
 * @ORM\Table(name="rfq_estimate_word_letter_template")
 * @ORM\Entity
 */
class RfqEstimateWordLetterTemplate
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idEstimateWordLetterTemplate", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idestimatewordlettertemplate;

    /**
     * @var string
     *
     * @ORM\Column(name="labelTemplate", type="string", length=255, nullable=true)
     */
    private $labeltemplate;

    /**
     * @var string
     *
     * @ORM\Column(name="paramTemplate", type="string", length=255, nullable=true)
     */
    private $paramtemplate;

    /**
     * @var string
     *
     * @ORM\Column(name="documentName", type="string", length=255, nullable=true)
     */
    private $documentname;

    /**
     * @var string
     *
     * @ORM\Column(name="documentFilePath", type="text", length=65535, nullable=true)
     */
    private $documentfilepath;



    /**
     * Get idestimatewordlettertemplate
     *
     * @return integer
     */
    public function getIdestimatewordlettertemplate()
    {
        return $this->idestimatewordlettertemplate;
    }

    /**
     * Set labeltemplate
     *
     * @param string $labeltemplate
     *
     * @return RfqEstimateWordLetterTemplate
     */
    public function setLabeltemplate($labeltemplate)
    {
        $this->labeltemplate = $labeltemplate;

        return $this;
    }

    /**
     * Get labeltemplate
     *
     * @return string
     */
    public function getLabeltemplate()
    {
        return $this->labeltemplate;
    }

    /**
     * Set paramtemplate
     *
     * @param string $paramtemplate
     *
     * @return RfqEstimateWordLetterTemplate
     */
    public function setParamtemplate($paramtemplate)
    {
        $this->paramtemplate = $paramtemplate;

        return $this;
    }

    /**
     * Get paramtemplate
     *
     * @return string
     */
    public function getParamtemplate()
    {
        return $this->paramtemplate;
    }

    /**
     * Set documentname
     *
     * @param string $documentname
     *
     * @return RfqEstimateWordLetterTemplate
     */
    public function setDocumentname($documentname)
    {
        $this->documentname = $documentname;

        return $this;
    }

    /**
     * Get documentname
     *
     * @return string
     */
    public function getDocumentname()
    {
        return $this->documentname;
    }

    /**
     * Set documentfilepath
     *
     * @param string $documentfilepath
     *
     * @return RfqEstimateWordLetterTemplate
     */
    public function setDocumentfilepath($documentfilepath)
    {
        $this->documentfilepath = $documentfilepath;

        return $this;
    }

    /**
     * Get documentfilepath
     *
     * @return string
     */
    public function getDocumentfilepath()
    {
        return $this->documentfilepath;
    }
}
