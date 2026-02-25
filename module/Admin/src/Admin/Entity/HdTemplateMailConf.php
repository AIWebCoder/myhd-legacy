<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdTemplateMailConf
 *
 * @ORM\Table(name="hd_template_mail_conf")
 * @ORM\Entity
 */
class HdTemplateMailConf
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
     * @var integer
     *
     * @ORM\Column(name="id_template", type="integer", nullable=false)
     */
    private $idTemplate;

    /**
     * @var string
     *
     * @ORM\Column(name="profil", type="string", length=55, nullable=false)
     */
    private $profil;

    /**
     * @var string
     *
     * @ORM\Column(name="type_contact", type="string", length=55, nullable=false)
     */
    private $typeContact;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_default_conf", type="boolean", nullable=false)
     */
    private $isDefaultConf = '0';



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
     * Set idTemplate
     *
     * @param integer $idTemplate
     *
     * @return HdTemplateMailConf
     */
    public function setIdTemplate($idTemplate)
    {
        $this->idTemplate = $idTemplate;

        return $this;
    }

    /**
     * Get idTemplate
     *
     * @return integer
     */
    public function getIdTemplate()
    {
        return $this->idTemplate;
    }

    /**
     * Set profil
     *
     * @param string $profil
     *
     * @return HdTemplateMailConf
     */
    public function setProfil($profil)
    {
        $this->profil = $profil;

        return $this;
    }

    /**
     * Get profil
     *
     * @return string
     */
    public function getProfil()
    {
        return $this->profil;
    }

    /**
     * Set typeContact
     *
     * @param string $typeContact
     *
     * @return HdTemplateMailConf
     */
    public function setTypeContact($typeContact)
    {
        $this->typeContact = $typeContact;

        return $this;
    }

    /**
     * Get typeContact
     *
     * @return string
     */
    public function getTypeContact()
    {
        return $this->typeContact;
    }

    /**
     * Set isDefaultConf
     *
     * @param boolean $isDefaultConf
     *
     * @return HdTemplateMailConf
     */
    public function setIsDefaultConf($isDefaultConf)
    {
        $this->isDefaultConf = $isDefaultConf;

        return $this;
    }

    /**
     * Get isDefaultConf
     *
     * @return boolean
     */
    public function getIsDefaultConf()
    {
        return $this->isDefaultConf;
    }
}
