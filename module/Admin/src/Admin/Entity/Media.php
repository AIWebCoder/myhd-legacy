<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Media
 *
 * @ORM\Table(name="media", uniqueConstraints={@ORM\UniqueConstraint(name="id_UNIQUE", columns={"id"})}, indexes={@ORM\Index(name="fk_media_comment1_idx", columns={"commentsid"}), @ORM\Index(name="idJob", columns={"idjobs"})})
 * @ORM\Entity
 */
class Media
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
     * @var string
     *
     * @ORM\Column(name="pathname", type="string", length=255, nullable=true)
     */
    private $pathname;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="date", type="datetime", nullable=true)
     */
    private $date;

    /**
     * @var string
     *
     * @ORM\Column(name="tokenMediaBat", type="string", length=255, nullable=true)
     */
    private $tokenmediabat;

    /**
     * @var string
     *
     * @ORM\Column(name="mediaNameBat", type="string", length=255, nullable=true)
     */
    private $medianamebat;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_prodfile", type="boolean", nullable=true)
     */
    private $isProdfile = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="mediaNameBatClient", type="string", length=255, nullable=true)
     */
    private $medianamebatclient;

    /**
     * @var string
     *
     * @ORM\Column(name="mediaNameBatsigne", type="string", length=255, nullable=true)
     */
    private $medianamebatsigne;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idjobs", referencedColumnName="idJob")
     * })
     */
    private $idjobs;

    /**
     * @var \Admin\Entity\Comment
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Comment")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="commentsid", referencedColumnName="idComment")
     * })
     */
    private $commentsid;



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
     * Set pathname
     *
     * @param string $pathname
     *
     * @return Media
     */
    public function setPathname($pathname)
    {
        $this->pathname = $pathname;

        return $this;
    }

    /**
     * Get pathname
     *
     * @return string
     */
    public function getPathname()
    {
        return $this->pathname;
    }

    /**
     * Set date
     *
     * @param \DateTime $date
     *
     * @return Media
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
     * Set tokenmediabat
     *
     * @param string $tokenmediabat
     *
     * @return Media
     */
    public function setTokenmediabat($tokenmediabat)
    {
        $this->tokenmediabat = $tokenmediabat;

        return $this;
    }

    /**
     * Get tokenmediabat
     *
     * @return string
     */
    public function getTokenmediabat()
    {
        return $this->tokenmediabat;
    }

    /**
     * Set medianamebat
     *
     * @param string $medianamebat
     *
     * @return Media
     */
    public function setMedianamebat($medianamebat)
    {
        $this->medianamebat = $medianamebat;

        return $this;
    }

    /**
     * Get medianamebat
     *
     * @return string
     */
    public function getMedianamebat()
    {
        return $this->medianamebat;
    }

    /**
     * Set isProdfile
     *
     * @param boolean $isProdfile
     *
     * @return Media
     */
    public function setIsProdfile($isProdfile)
    {
        $this->isProdfile = $isProdfile;

        return $this;
    }

    /**
     * Get isProdfile
     *
     * @return boolean
     */
    public function getIsProdfile()
    {
        return $this->isProdfile;
    }

    /**
     * Set medianamebatclient
     *
     * @param string $medianamebatclient
     *
     * @return Media
     */
    public function setMedianamebatclient($medianamebatclient)
    {
        $this->medianamebatclient = $medianamebatclient;

        return $this;
    }

    /**
     * Get medianamebatclient
     *
     * @return string
     */
    public function getMedianamebatclient()
    {
        return $this->medianamebatclient;
    }

    /**
     * Set medianamebatsigne
     *
     * @param string $medianamebatsigne
     *
     * @return Media
     */
    public function setMedianamebatsigne($medianamebatsigne)
    {
        $this->medianamebatsigne = $medianamebatsigne;

        return $this;
    }

    /**
     * Get medianamebatsigne
     *
     * @return string
     */
    public function getMedianamebatsigne()
    {
        return $this->medianamebatsigne;
    }

    /**
     * Set idjobs
     *
     * @param \Admin\Entity\Job $idjobs
     *
     * @return Media
     */
    public function setIdjobs(\Admin\Entity\Job $idjobs = null)
    {
        $this->idjobs = $idjobs;

        return $this;
    }

    /**
     * Get idjobs
     *
     * @return \Admin\Entity\Job
     */
    public function getIdjobs()
    {
        return $this->idjobs;
    }

    /**
     * Set commentsid
     *
     * @param \Admin\Entity\Comment $commentsid
     *
     * @return Media
     */
    public function setCommentsid(\Admin\Entity\Comment $commentsid = null)
    {
        $this->commentsid = $commentsid;

        return $this;
    }

    /**
     * Get commentsid
     *
     * @return \Admin\Entity\Comment
     */
    public function getCommentsid()
    {
        return $this->commentsid;
    }
}
