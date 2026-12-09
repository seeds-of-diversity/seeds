<?php

class BoardVoteApp
{
    private $oApp, $oBucket;
    private $ns = 'boardVote2027';

    function __construct( SEEDAppConsole $oApp )
    {
        $this->oApp = $oApp;
        $this->oBucket = new SEEDMetaTable_StringBucket($this->oApp->kfdb);
    }

    function DrawApp()
    {
        //SEEDPRG();

        $s = "";
        $bVoted = false;

        if( ($bLogin = $this->oApp->sess->IsLogin()) ) {
            $k_bVoted = "bVoted{$this->oApp->sess->GetUID()}";
            $bVoted = $this->oBucket->GetStr($this->ns, $k_bVoted);

            if( !$bVoted && SEEDInput_Str('btnVote') && ($raVote = @$_REQUEST['vote1']) && count($raVote)>0 && count($raVote)<=4 ) {
                foreach($raVote as $candidate) {
                    $k_nVotes = "nVotes_{$candidate}";
                    $n = intval($this->oBucket->GetStr($this->ns, $k_nVotes));
                    $this->oBucket->PutStr($this->ns, $k_nVotes, $n + 1);
                }
                $this->oBucket->PutStr($this->ns, $k_bVoted, 1);
            }

            $bVoted = $this->oBucket->GetStr($this->ns, $k_bVoted);
        }

        include_once(SEEDLIB."SEEDTemplate/masterTemplate.php");

        $oMT = new SoDMasterTemplate( $this->oApp, ['raSEEDTemplateMakerParms'=>['fTemplates'=>[SEEDAPP."website/board_vote.html"]]] );
        $vars = [
            'bLogin'=>$bLogin,
            'bVoted'=>$bVoted,
        ];
        $s .= $oMT->GetTmpl()->ExpandTmpl('main_page', $vars );

        return($s);
    }

    function DrawResults()
    {
        $nVotes = $this->oApp->kfdb->Query1("SELECT count(*) FROM SEEDMetaTable_StringBucket WHERE _status=0 AND ns='{$this->ns}' AND k LIKE 'bVoted%'");

        $s = "<h3>This page will not be public in a real election</h3>
              <p>You don't have to login to see this page right now, but if this were a real election this page would be hidden from public view</p>
              <p>&nbsp;</p>
              <h3>Results</h3>
              <p>{$nVotes} members have voted so far</p>
              <table border='1'>";
        foreach(['bambam'=>"Bam-bam",'barney'=>"Barney",'betty'=>"Betty",'dino'=>"Dino",'fred'=>"Fred",'mrslate'=>"Mr. Slate",'pebbles'=>"Pebbles",'wilma'=>"Wilma"] as $k => $v ) {
            $n = intval($this->oBucket->GetStr($this->ns, "nVotes_{$k}"));
            $s .= "<tr><td style='padding:10px'>$v</td><td style='padding:10px'>$n</td></tr>";
        }
        $s .= "</table>";

        return($s);
    }
}