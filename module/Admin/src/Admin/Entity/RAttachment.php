<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RAttachment
 *
 * @ORM\Table(name="r_attachment", indexes={@ORM\Index(name="fk_r_attachment_r_mail1_idx", columns={"idfk_mail"})})
 * @ORM\Entity
 */
class RAttachment
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id_attachment", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idAttachment;

    /**
     * @var string
     *
     * @ORM\Column(name="attachment", type="string", length=255, nullable=true)
     */
    private $attachment;

    /**
     * @var string
     *
     * @ORM\Column(name="path", type="text", length=65535, nullable=true)
     */
    private $path;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=true)
     */
    private $type;

    /**
     * @var string
     *
     * @ORM\Column(name="size", type="string", length=45, nullable=true)
     */
    private $size;

    /**
     * @var \Admin\Entity\RMail
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\RMail")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idfk_mail", referencedColumnName="id_courier")
     * })
     */
    private $idfkMail;



    /**
     * Get idAttachment
     *
     * @return integer
     */
    public function getIdAttachment()
    {
        return $this->idAttachment;
    }

    /**
     * Set attachment
     *
     * @param string $attachment
     *
     * @return RAttachment
     */
    public function setAttachment($attachment)
    {
        $this->attachment = $attachment;

        return $this;
    }

    /**
     * Get attachment
     *
     * @return string
     */
    public function getAttachment()
    {
        return $this->attachment;
    }

    /**
     * Set path
     *
     * @param string $path
     *
     * @return RAttachment
     */
    public function setPath($path)
    {
        $this->path = $path;

        return $this;
    }

    /**
     * Get path
     *
     * @return string
     */
    public function getPath()
    {
        return $this->path;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return RAttachment
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set size
     *
     * @param string $size
     *
     * @return RAttachment
     */
    public function setSize($size)
    {
        $this->size = $size;

        return $this;
    }

    /**
     * Get size
     *
     * @return string
     */
    public function getSize()
    {
        return $this->size;
    }

    /**
     * Set idfkMail
     *
     * @param \Admin\Entity\RMail $idfkMail
     *
     * @return RAttachment
     */
    public function setIdfkMail(\Admin\Entity\RMail $idfkMail = null)
    {
        $this->idfkMail = $idfkMail;

        return $this;
    }

    /**
     * Get idfkMail
     *
     * @return \Admin\Entity\RMail
     */
    public function getIdfkMail()
    {
        return $this->idfkMail;
    }
}
