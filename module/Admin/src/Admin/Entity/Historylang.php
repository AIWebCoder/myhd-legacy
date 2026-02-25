<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Historylang
 *
 * @ORM\Table(name="historylang", indexes={@ORM\Index(name="FK_historyHasLang", columns={"historyIdhistory"}), @ORM\Index(name="FK_historylangHasLang", columns={"langIdlang"})})
 * @ORM\Entity
 */
class Historylang
{
    /**
     * @var string
     *
     * @ORM\Column(name="nameLangHistory", type="string", length=250, nullable=false)
     */
    private $namelanghistory;

    /**
     * @var string
     *
     * @ORM\Column(name="templateLangHistory", type="string", length=250, nullable=true)
     */
    private $templatelanghistory;

    /**
     * @var \Admin\Entity\History
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\History")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="historyIdhistory", referencedColumnName="idHistory")
     * })
     */
    private $historyidhistory;

    /**
     * @var \Admin\Entity\Lang
     *
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     * @ORM\OneToOne(targetEntity="Admin\Entity\Lang")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="langIdlang", referencedColumnName="idLang")
     * })
     */
    private $langidlang;



    /**
     * Set namelanghistory
     *
     * @param string $namelanghistory
     *
     * @return Historylang
     */
    public function setNamelanghistory($namelanghistory)
    {
        $this->namelanghistory = $namelanghistory;

        return $this;
    }

    /**
     * Get namelanghistory
     *
     * @return string
     */
    public function getNamelanghistory()
    {
        return $this->namelanghistory;
    }

    /**
     * Set templatelanghistory
     *
     * @param string $templatelanghistory
     *
     * @return Historylang
     */
    public function setTemplatelanghistory($templatelanghistory)
    {
        $this->templatelanghistory = $templatelanghistory;

        return $this;
    }

    /**
     * Get templatelanghistory
     *
     * @return string
     */
    public function getTemplatelanghistory()
    {
        return $this->templatelanghistory;
    }

    /**
     * Set historyidhistory
     *
     * @param \Admin\Entity\History $historyidhistory
     *
     * @return Historylang
     */
    public function setHistoryidhistory(\Admin\Entity\History $historyidhistory = null)
    {
        $this->historyidhistory = $historyidhistory;

        return $this;
    }

    /**
     * Get historyidhistory
     *
     * @return \Admin\Entity\History
     */
    public function getHistoryidhistory()
    {
        return $this->historyidhistory;
    }

    /**
     * Set langidlang
     *
     * @param \Admin\Entity\Lang $langidlang
     *
     * @return Historylang
     */
    public function setLangidlang(\Admin\Entity\Lang $langidlang)
    {
        $this->langidlang = $langidlang;

        return $this;
    }

    /**
     * Get langidlang
     *
     * @return \Admin\Entity\Lang
     */
    public function getLangidlang()
    {
        return $this->langidlang;
    }
}
