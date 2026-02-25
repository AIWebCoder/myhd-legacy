<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PDecoupeFormeFichier
 *
 * @ORM\Table(name="p_decoupe_forme_fichier", indexes={@ORM\Index(name="id_forme", columns={"id_forme"}), @ORM\Index(name="id_fichier", columns={"id_fichier"})})
 * @ORM\Entity
 */
class PDecoupeFormeFichier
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
     * @var \DateTime
     *
     * @ORM\Column(name="date_association", type="datetime", nullable=false)
     */
    private $dateAssociation;

    /**
     * @var \Admin\Entity\PDecoupeForme
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PDecoupeForme")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_forme", referencedColumnName="id")
     * })
     */
    private $idForme;

    /**
     * @var \Admin\Entity\PDecoupeFichier
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PDecoupeFichier")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_fichier", referencedColumnName="id")
     * })
     */
    private $idFichier;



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
     * Set dateAssociation
     *
     * @param \DateTime $dateAssociation
     *
     * @return PDecoupeFormeFichier
     */
    public function setDateAssociation($dateAssociation)
    {
        $this->dateAssociation = $dateAssociation;

        return $this;
    }

    /**
     * Get dateAssociation
     *
     * @return \DateTime
     */
    public function getDateAssociation()
    {
        return $this->dateAssociation;
    }

    /**
     * Set idForme
     *
     * @param \Admin\Entity\PDecoupeForme $idForme
     *
     * @return PDecoupeFormeFichier
     */
    public function setIdForme(\Admin\Entity\PDecoupeForme $idForme = null)
    {
        $this->idForme = $idForme;

        return $this;
    }

    /**
     * Get idForme
     *
     * @return \Admin\Entity\PDecoupeForme
     */
    public function getIdForme()
    {
        return $this->idForme;
    }

    /**
     * Set idFichier
     *
     * @param \Admin\Entity\PDecoupeFichier $idFichier
     *
     * @return PDecoupeFormeFichier
     */
    public function setIdFichier(\Admin\Entity\PDecoupeFichier $idFichier = null)
    {
        $this->idFichier = $idFichier;

        return $this;
    }

    /**
     * Get idFichier
     *
     * @return \Admin\Entity\PDecoupeFichier
     */
    public function getIdFichier()
    {
        return $this->idFichier;
    }
}
