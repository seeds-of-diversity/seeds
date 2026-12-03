<?php


include_once(SEEDLIB."google/GoogleSheets.php");
include_once(SEEDLIB."sl/QServerRosetta.php");

class QServerSLAdoption extends SEEDQ
{
    private $oSLDB;

    function __construct( SEEDAppSessionAccount $oApp, $raConfig = [] )
    {
        parent::__construct( $oApp, $raConfig );
        $this->oSLDB = new SLDBCollection($oApp, []);
    }

    function Cmd( $cmd, $parms )
    {
        $rQ = $this->GetEmptyRQ();

        list($bAccess,$rQ['sErr']) = $this->TestPerm($cmd, 'sladopt', 'SLCollection');
        if( !$bAccess ) goto done;

        switch( strtolower($cmd) ) {
            // read the adoptions priority and reserved varieties google sheet, and update the names and adoption columns
            // note cmd with no hyphen is publicly readable (necessary because the Store has to read this
            case 'sladopt.readfromsheet':
                $rQ = $this->readPriorityReservedSheet();
                $rQ['bHandled'] = true;
                break;

            // read the adoptions priority and reserved varieties google sheet, and update the names and adoption columns
            case 'sladopt--updatesheet':
                $rQ = $this->updatePriorityReservedSheet();
                $rQ['bHandled'] = true;
                break;
        }

        done:
        return($rQ);
    }

    private function readPriorityReservedSheet()
    {
        $rQ = $this->GetEmptyRQ();

        $oQRosetta = new QServerRosetta($this->oApp);

        // Get the kPcv numbers
        list($oGoogleSheet,$sErr) = $this->getGoogleSheet("1gtHPJc8j7qZcGpGG62Njf6jhUL0NTjMnZK6FJUBnL9E");
        if( !$oGoogleSheet ) {
            $rQ['sErr'] = $sErr;
            goto done;
        }
        $raG = $oGoogleSheet->GetRowsWithNamedColumns('priority');

        $rQ['raOut'] = array_column($raG,'cv');
        $rQ['bOk'] = true;

        done:
        return($rQ);
    }

    private function updatePriorityReservedSheet()
    {
        $rQ = $this->GetEmptyRQ();

        $oQRosetta = new QServerRosetta($this->oApp);

        // Get the kPcv numbers
        list($oGoogleSheet,$sErr) = $this->getGoogleSheet("1gtHPJc8j7qZcGpGG62Njf6jhUL0NTjMnZK6FJUBnL9E");
        if( !$oGoogleSheet ) {
            $rQ['sErr'] = $sErr;
            goto done;
        }
        $raG = $oGoogleSheet->GetRowsWithNamedColumns('priority');
        $raG2 = [];
        foreach($raG as $ra) {
            if(($kPcv = intval($ra['cv'])) && ($rQRosetta = $oQRosetta->Cmd('rosetta-cultivarinfo', ['kPcv'=>$kPcv, 'mode'=>'all']))) {
                $ra['name'] = "{$rQRosetta['raOut']['PxS']['S_psp']} : {$rQRosetta['raOut']['PxS']['P_name']}";
                $ra['adoption'] = floatval($rQRosetta['raOut']['fAdoption']);
            } else {
                $ra['name'] = "";
                $ra['adoption'] = "";
            }
            $raG2[] = $ra;
        }
        for($i=0; $i < count($raG2); ++$i) {
            $row = ['name'=>$raG2[$i]['name'], 'adoption'=>$raG2[$i]['adoption']];
            $oGoogleSheet->WriteCellsWithNamedColumns('priority', $i+2, $row);
        }

        $rQ['bOk'] = true;

        done:
        return($rQ);
    }

    private function getGoogleSheet(string $idSpreadsheet)
    {
        $oGoogleSheet = null;
        $sErr = "";

        if( $idSpreadsheet ) {
            $oGoogleSheet = new SEEDGoogleSheets_NamedColumns(
                        ['appName' => 'My PHP App',
                         'authConfigFname' => SEEDCONFIG_DIR."sod-public-outreach-info-e36071bac3b1.json",
                         'idSpreadsheet' => $idSpreadsheet] );
        } else {
            $sErr = "<div class='alert alert-warning'>Specify the google spreadsheet address and sheet name above</div>";
        }

        return([$oGoogleSheet,$sErr]);
    }
}
