<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTypeContact
 *
 * @ORM\Table(name="hd_type_contact")
 * @ORM\Entity
 */
class HdTypeContact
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
     * @ORM\Column(name="code", type="string", length=45, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=false)
     */
    private $label;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_config_mail", type="boolean", nullable=false)
     */
    private $isConfigMail = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_hd", type="boolean", nullable=false)
     */
    private $isHd = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_frs", type="boolean", nullable=false)
     */
    private $isFrs = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_clt", type="boolean", nullable=false)
     */
    private $isClt = '0';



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
     * Set code
     *
     * @param string $code
     *
     * @return HdTypeContact
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set label
     *
     * @param string $label
     *
     * @return HdTypeContact
     */
    public function setLabel($label)
    {
        $this->label = $label;

        return $this;
    }

    /**
     * Get label
     *
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * Set isConfigMail
     *
     * @param boolean $isConfigMail
     *
     * @return HdTypeContact
     */
    public function setIsConfigMail($isConfigMail)
    {
        $this->isConfigMail = $isConfigMail;

        return $this;
    }

    /**
     * Get isConfigMail
     *
     * @return boolean
     */
    public function getIsConfigMail()
    {
        return $this->isConfigMail;
    }

    /**
     * Set isHd
     *
     * @param boolean $isHd
     *
     * @return HdTypeContact
     */
    public function setIsHd($isHd)
    {
        $this->isHd = $isHd;

        return $this;
    }

    /**
     * Get isHd
     *
     * @return boolean
     */
    public function getIsHd()
    {
        return $this->isHd;
    }

    /**
     * Set isFrs
     *
     * @param boolean $isFrs
     *
     * @return HdTypeContact
     */
    public function setIsFrs($isFrs)
    {
        $this->isFrs = $isFrs;

        return $this;
    }

    /**
     * Get isFrs
     *
     * @return boolean
     */
    public function getIsFrs()
    {
        return $this->isFrs;
    }

    /**
     * Set isClt
     *
     * @param boolean $isClt
     *
     * @return HdTypeContact
     */
    public function setIsClt($isClt)
    {
        $this->isClt = $isClt;

        return $this;
    }

    /**
     * Get isClt
     *
     * @return boolean
     */
    public function getIsClt()
    {
        return $this->isClt;
    }
}
