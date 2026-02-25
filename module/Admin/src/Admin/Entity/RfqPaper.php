<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RfqPaper
 *
 * @ORM\Table(name="rfq_paper")
 * @ORM\Entity
 */
class RfqPaper
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPaper", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="labelPersoPaper", type="string", length=255, nullable=true)
     */
    private $labelpersopaper;

    /**
     * @var string
     *
     * @ORM\Column(name="labelPaper", type="string", length=255, nullable=true)
     */
    private $labelpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="descPaper", type="string", length=255, nullable=true)
     */
    private $descpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="codePaper", type="string", length=45, nullable=true)
     */
    private $codepaper;

    /**
     * @var string
     *
     * @ORM\Column(name="cfamPaper", type="string", length=45, nullable=true)
     */
    private $cfampaper;

    /**
     * @var string
     *
     * @ORM\Column(name="lfamPaper", type="string", length=255, nullable=true)
     */
    private $lfampaper;

    /**
     * @var string
     *
     * @ORM\Column(name="coulPaper", type="string", length=45, nullable=true)
     */
    private $coulpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="lcoulpaper", type="string", length=255, nullable=true)
     */
    private $lcoulpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="grammPaper", type="string", length=45, nullable=true)
     */
    private $grammpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="longPaper", type="string", length=45, nullable=true)
     */
    private $longpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="largPaper", type="string", length=45, nullable=true)
     */
    private $largpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="crapidePaper", type="string", length=45, nullable=true)
     */
    private $crapidepaper;

    /**
     * @var string
     *
     * @ORM\Column(name="ctypePaper", type="string", length=45, nullable=true)
     */
    private $ctypepaper;

    /**
     * @var string
     *
     * @ORM\Column(name="ltypePaper", type="string", length=255, nullable=true)
     */
    private $ltypepaper;

    /**
     * @var string
     *
     * @ORM\Column(name="certificationPaper", type="string", length=255, nullable=true)
     */
    private $certificationpaper;

    /**
     * @var string
     *
     * @ORM\Column(name="xmlPaper", type="text", length=65535, nullable=true)
     */
    private $xmlpaper;

    /**
     * @var boolean
     *
     * @ORM\Column(name="enabled", type="boolean", nullable=false)
     */
    private $enabled = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActifMyHd", type="boolean", nullable=true)
     */
    private $isactifmyhd = '0';



    /**
     * Get idpaper
     *
     * @return integer
     */
    public function getIdpaper()
    {
        return $this->idpaper;
    }

    /**
     * Set labelpersopaper
     *
     * @param string $labelpersopaper
     *
     * @return RfqPaper
     */
    public function setLabelpersopaper($labelpersopaper)
    {
        $this->labelpersopaper = $labelpersopaper;

        return $this;
    }

    /**
     * Get labelpersopaper
     *
     * @return string
     */
    public function getLabelpersopaper()
    {
        return $this->labelpersopaper;
    }

    /**
     * Set labelpaper
     *
     * @param string $labelpaper
     *
     * @return RfqPaper
     */
    public function setLabelpaper($labelpaper)
    {
        $this->labelpaper = $labelpaper;

        return $this;
    }

    /**
     * Get labelpaper
     *
     * @return string
     */
    public function getLabelpaper()
    {
        return $this->labelpaper;
    }

    /**
     * Set descpaper
     *
     * @param string $descpaper
     *
     * @return RfqPaper
     */
    public function setDescpaper($descpaper)
    {
        $this->descpaper = $descpaper;

        return $this;
    }

    /**
     * Get descpaper
     *
     * @return string
     */
    public function getDescpaper()
    {
        return $this->descpaper;
    }

    /**
     * Set codepaper
     *
     * @param string $codepaper
     *
     * @return RfqPaper
     */
    public function setCodepaper($codepaper)
    {
        $this->codepaper = $codepaper;

        return $this;
    }

    /**
     * Get codepaper
     *
     * @return string
     */
    public function getCodepaper()
    {
        return $this->codepaper;
    }

    /**
     * Set cfampaper
     *
     * @param string $cfampaper
     *
     * @return RfqPaper
     */
    public function setCfampaper($cfampaper)
    {
        $this->cfampaper = $cfampaper;

        return $this;
    }

    /**
     * Get cfampaper
     *
     * @return string
     */
    public function getCfampaper()
    {
        return $this->cfampaper;
    }

    /**
     * Set lfampaper
     *
     * @param string $lfampaper
     *
     * @return RfqPaper
     */
    public function setLfampaper($lfampaper)
    {
        $this->lfampaper = $lfampaper;

        return $this;
    }

    /**
     * Get lfampaper
     *
     * @return string
     */
    public function getLfampaper()
    {
        return $this->lfampaper;
    }

    /**
     * Set coulpaper
     *
     * @param string $coulpaper
     *
     * @return RfqPaper
     */
    public function setCoulpaper($coulpaper)
    {
        $this->coulpaper = $coulpaper;

        return $this;
    }

    /**
     * Get coulpaper
     *
     * @return string
     */
    public function getCoulpaper()
    {
        return $this->coulpaper;
    }

    /**
     * Set lcoulpaper
     *
     * @param string $lcoulpaper
     *
     * @return RfqPaper
     */
    public function setLcoulpaper($lcoulpaper)
    {
        $this->lcoulpaper = $lcoulpaper;

        return $this;
    }

    /**
     * Get lcoulpaper
     *
     * @return string
     */
    public function getLcoulpaper()
    {
        return $this->lcoulpaper;
    }

    /**
     * Set grammpaper
     *
     * @param string $grammpaper
     *
     * @return RfqPaper
     */
    public function setGrammpaper($grammpaper)
    {
        $this->grammpaper = $grammpaper;

        return $this;
    }

    /**
     * Get grammpaper
     *
     * @return string
     */
    public function getGrammpaper()
    {
        return $this->grammpaper;
    }

    /**
     * Set longpaper
     *
     * @param string $longpaper
     *
     * @return RfqPaper
     */
    public function setLongpaper($longpaper)
    {
        $this->longpaper = $longpaper;

        return $this;
    }

    /**
     * Get longpaper
     *
     * @return string
     */
    public function getLongpaper()
    {
        return $this->longpaper;
    }

    /**
     * Set largpaper
     *
     * @param string $largpaper
     *
     * @return RfqPaper
     */
    public function setLargpaper($largpaper)
    {
        $this->largpaper = $largpaper;

        return $this;
    }

    /**
     * Get largpaper
     *
     * @return string
     */
    public function getLargpaper()
    {
        return $this->largpaper;
    }

    /**
     * Set crapidepaper
     *
     * @param string $crapidepaper
     *
     * @return RfqPaper
     */
    public function setCrapidepaper($crapidepaper)
    {
        $this->crapidepaper = $crapidepaper;

        return $this;
    }

    /**
     * Get crapidepaper
     *
     * @return string
     */
    public function getCrapidepaper()
    {
        return $this->crapidepaper;
    }

    /**
     * Set ctypepaper
     *
     * @param string $ctypepaper
     *
     * @return RfqPaper
     */
    public function setCtypepaper($ctypepaper)
    {
        $this->ctypepaper = $ctypepaper;

        return $this;
    }

    /**
     * Get ctypepaper
     *
     * @return string
     */
    public function getCtypepaper()
    {
        return $this->ctypepaper;
    }

    /**
     * Set ltypepaper
     *
     * @param string $ltypepaper
     *
     * @return RfqPaper
     */
    public function setLtypepaper($ltypepaper)
    {
        $this->ltypepaper = $ltypepaper;

        return $this;
    }

    /**
     * Get ltypepaper
     *
     * @return string
     */
    public function getLtypepaper()
    {
        return $this->ltypepaper;
    }

    /**
     * Set certificationpaper
     *
     * @param string $certificationpaper
     *
     * @return RfqPaper
     */
    public function setCertificationpaper($certificationpaper)
    {
        $this->certificationpaper = $certificationpaper;

        return $this;
    }

    /**
     * Get certificationpaper
     *
     * @return string
     */
    public function getCertificationpaper()
    {
        return $this->certificationpaper;
    }

    /**
     * Set xmlpaper
     *
     * @param string $xmlpaper
     *
     * @return RfqPaper
     */
    public function setXmlpaper($xmlpaper)
    {
        $this->xmlpaper = $xmlpaper;

        return $this;
    }

    /**
     * Get xmlpaper
     *
     * @return string
     */
    public function getXmlpaper()
    {
        return $this->xmlpaper;
    }

    /**
     * Set enabled
     *
     * @param boolean $enabled
     *
     * @return RfqPaper
     */
    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;

        return $this;
    }

    /**
     * Get enabled
     *
     * @return boolean
     */
    public function getEnabled()
    {
        return $this->enabled;
    }

    /**
     * Set isactifmyhd
     *
     * @param boolean $isactifmyhd
     *
     * @return RfqPaper
     */
    public function setIsactifmyhd($isactifmyhd)
    {
        $this->isactifmyhd = $isactifmyhd;

        return $this;
    }

    /**
     * Get isactifmyhd
     *
     * @return boolean
     */
    public function getIsactifmyhd()
    {
        return $this->isactifmyhd;
    }
}
