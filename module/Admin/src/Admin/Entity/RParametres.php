<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * RParametres
 *
 * @ORM\Table(name="r_parametres")
 * @ORM\Entity
 */
class RParametres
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
     * @ORM\Column(name="label", type="string", length=255, nullable=true)
     */
    private $label;

    /**
     * @var boolean
     *
     * @ORM\Column(name="active", type="boolean", nullable=false)
     */
    private $active = '1';

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_checkbox", type="boolean", nullable=false)
     */
    private $isCheckbox = '0';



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
     * Set label
     *
     * @param string $label
     *
     * @return RParametres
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
     * Set active
     *
     * @param boolean $active
     *
     * @return RParametres
     */
    public function setActive($active)
    {
        $this->active = $active;

        return $this;
    }

    /**
     * Get active
     *
     * @return boolean
     */
    public function getActive()
    {
        return $this->active;
    }

    /**
     * Set isCheckbox
     *
     * @param boolean $isCheckbox
     *
     * @return RParametres
     */
    public function setIsCheckbox($isCheckbox)
    {
        $this->isCheckbox = $isCheckbox;

        return $this;
    }

    /**
     * Get isCheckbox
     *
     * @return boolean
     */
    public function getIsCheckbox()
    {
        return $this->isCheckbox;
    }
}
