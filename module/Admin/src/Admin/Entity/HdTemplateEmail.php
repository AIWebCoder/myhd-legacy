<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTemplateEmail
 *
 * @ORM\Table(name="hd_template_email")
 * @ORM\Entity
 */
class HdTemplateEmail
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
     * @ORM\Column(name="subject_email", type="text", length=65535, nullable=true)
     */
    private $subjectEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="source_mail", type="string", length=55, nullable=true)
     */
    private $sourceMail;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_auto_envoi", type="boolean", nullable=false)
     */
    private $isAutoEnvoi = '1';

    /**
     * @var string
     *
     * @ORM\Column(name="content_email", type="text", length=65535, nullable=true)
     */
    private $contentEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="type_email", type="string", length=255, nullable=true)
     */
    private $typeEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="url_image", type="string", length=255, nullable=true)
     */
    private $urlImage;

    /**
     * @var string
     *
     * @ORM\Column(name="name_email", type="string", length=255, nullable=true)
     */
    private $nameEmail;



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
     * Set subjectEmail
     *
     * @param string $subjectEmail
     *
     * @return HdTemplateEmail
     */
    public function setSubjectEmail($subjectEmail)
    {
        $this->subjectEmail = $subjectEmail;

        return $this;
    }

    /**
     * Get subjectEmail
     *
     * @return string
     */
    public function getSubjectEmail()
    {
        return $this->subjectEmail;
    }

    /**
     * Set sourceMail
     *
     * @param string $sourceMail
     *
     * @return HdTemplateEmail
     */
    public function setSourceMail($sourceMail)
    {
        $this->sourceMail = $sourceMail;

        return $this;
    }

    /**
     * Get sourceMail
     *
     * @return string
     */
    public function getSourceMail()
    {
        return $this->sourceMail;
    }

    /**
     * Set isAutoEnvoi
     *
     * @param boolean $isAutoEnvoi
     *
     * @return HdTemplateEmail
     */
    public function setIsAutoEnvoi($isAutoEnvoi)
    {
        $this->isAutoEnvoi = $isAutoEnvoi;

        return $this;
    }

    /**
     * Get isAutoEnvoi
     *
     * @return boolean
     */
    public function getIsAutoEnvoi()
    {
        return $this->isAutoEnvoi;
    }

    /**
     * Set contentEmail
     *
     * @param string $contentEmail
     *
     * @return HdTemplateEmail
     */
    public function setContentEmail($contentEmail)
    {
        $this->contentEmail = $contentEmail;

        return $this;
    }

    /**
     * Get contentEmail
     *
     * @return string
     */
    public function getContentEmail()
    {
        return $this->contentEmail;
    }

    /**
     * Set typeEmail
     *
     * @param string $typeEmail
     *
     * @return HdTemplateEmail
     */
    public function setTypeEmail($typeEmail)
    {
        $this->typeEmail = $typeEmail;

        return $this;
    }

    /**
     * Get typeEmail
     *
     * @return string
     */
    public function getTypeEmail()
    {
        return $this->typeEmail;
    }

    /**
     * Set urlImage
     *
     * @param string $urlImage
     *
     * @return HdTemplateEmail
     */
    public function setUrlImage($urlImage)
    {
        $this->urlImage = $urlImage;

        return $this;
    }

    /**
     * Get urlImage
     *
     * @return string
     */
    public function getUrlImage()
    {
        return $this->urlImage;
    }

    /**
     * Set nameEmail
     *
     * @param string $nameEmail
     *
     * @return HdTemplateEmail
     */
    public function setNameEmail($nameEmail)
    {
        $this->nameEmail = $nameEmail;

        return $this;
    }

    /**
     * Get nameEmail
     *
     * @return string
     */
    public function getNameEmail()
    {
        return $this->nameEmail;
    }
}
