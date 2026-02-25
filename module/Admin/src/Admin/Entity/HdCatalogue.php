<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdCatalogue
 *
 * @ORM\Table(name="hd_catalogue", indexes={@ORM\Index(name="idParent", columns={"idParent"})})
 * @ORM\Entity
 */
class HdCatalogue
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
     * @ORM\Column(name="code", type="string", length=45, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="description", type="text", length=65535, nullable=true)
     */
    private $description;

    /**
     * @var string
     *
     * @ORM\Column(name="img", type="text", length=65535, nullable=true)
     */
    private $img;

    /**
     * @var string
     *
     * @ORM\Column(name="icon", type="text", length=65535, nullable=true)
     */
    private $icon;

    /**
     * @var integer
     *
     * @ORM\Column(name="orderShow", type="integer", nullable=false)
     */
    private $ordershow = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isActive", type="boolean", nullable=false)
     */
    private $isactive = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isShowInCatalogue", type="boolean", nullable=false)
     */
    private $isshowincatalogue = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isVisibleClient", type="boolean", nullable=false)
     */
    private $isvisibleclient = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="isVisibleInterne", type="boolean", nullable=false)
     */
    private $isvisibleinterne = '1';

    /**
     * @var integer
     *
     * @ORM\Column(name="typeShow", type="integer", nullable=false)
     */
    private $typeshow = '1';

    /**
     * @var \Admin\Entity\HdCatalogue
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdCatalogue")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="idParent", referencedColumnName="id")
     * })
     */
    private $idparent;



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
     * @return HdCatalogue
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
     * Set name
     *
     * @param string $name
     *
     * @return HdCatalogue
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set description
     *
     * @param string $description
     *
     * @return HdCatalogue
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set img
     *
     * @param string $img
     *
     * @return HdCatalogue
     */
    public function setImg($img)
    {
        $this->img = $img;

        return $this;
    }

    /**
     * Get img
     *
     * @return string
     */
    public function getImg()
    {
        return $this->img;
    }

    /**
     * Set icon
     *
     * @param string $icon
     *
     * @return HdCatalogue
     */
    public function setIcon($icon)
    {
        $this->icon = $icon;

        return $this;
    }

    /**
     * Get icon
     *
     * @return string
     */
    public function getIcon()
    {
        return $this->icon;
    }

    /**
     * Set ordershow
     *
     * @param integer $ordershow
     *
     * @return HdCatalogue
     */
    public function setOrdershow($ordershow)
    {
        $this->ordershow = $ordershow;

        return $this;
    }

    /**
     * Get ordershow
     *
     * @return integer
     */
    public function getOrdershow()
    {
        return $this->ordershow;
    }

    /**
     * Set isactive
     *
     * @param boolean $isactive
     *
     * @return HdCatalogue
     */
    public function setIsactive($isactive)
    {
        $this->isactive = $isactive;

        return $this;
    }

    /**
     * Get isactive
     *
     * @return boolean
     */
    public function getIsactive()
    {
        return $this->isactive;
    }

    /**
     * Set isshowincatalogue
     *
     * @param boolean $isshowincatalogue
     *
     * @return HdCatalogue
     */
    public function setIsshowincatalogue($isshowincatalogue)
    {
        $this->isshowincatalogue = $isshowincatalogue;

        return $this;
    }

    /**
     * Get isshowincatalogue
     *
     * @return boolean
     */
    public function getIsshowincatalogue()
    {
        return $this->isshowincatalogue;
    }

    /**
     * Set isvisibleclient
     *
     * @param boolean $isvisibleclient
     *
     * @return HdCatalogue
     */
    public function setIsvisibleclient($isvisibleclient)
    {
        $this->isvisibleclient = $isvisibleclient;

        return $this;
    }

    /**
     * Get isvisibleclient
     *
     * @return boolean
     */
    public function getIsvisibleclient()
    {
        return $this->isvisibleclient;
    }

    /**
     * Set isvisibleinterne
     *
     * @param boolean $isvisibleinterne
     *
     * @return HdCatalogue
     */
    public function setIsvisibleinterne($isvisibleinterne)
    {
        $this->isvisibleinterne = $isvisibleinterne;

        return $this;
    }

    /**
     * Get isvisibleinterne
     *
     * @return boolean
     */
    public function getIsvisibleinterne()
    {
        return $this->isvisibleinterne;
    }

    /**
     * Set typeshow
     *
     * @param integer $typeshow
     *
     * @return HdCatalogue
     */
    public function setTypeshow($typeshow)
    {
        $this->typeshow = $typeshow;

        return $this;
    }

    /**
     * Get typeshow
     *
     * @return integer
     */
    public function getTypeshow()
    {
        return $this->typeshow;
    }

    /**
     * Set idparent
     *
     * @param \Admin\Entity\HdCatalogue $idparent
     *
     * @return HdCatalogue
     */
    public function setIdparent(\Admin\Entity\HdCatalogue $idparent = null)
    {
        $this->idparent = $idparent;

        return $this;
    }

    /**
     * Get idparent
     *
     * @return \Admin\Entity\HdCatalogue
     */
    public function getIdparent()
    {
        return $this->idparent;
    }
}
