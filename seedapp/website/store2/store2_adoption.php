<?php

include_once(SEEDLIB."sl/QServerSLAdoption.php");

class Store2App_Adoption
{
    private $oStore;

    function __construct( Store2App $oStore )
    {
        $this->oStore = $oStore;
    }

    function DrawPage()
    {
        $s = "";

        $sPriorityList = "<h4>Our Current Priority Varieties</h4>";
        $raList = [50=>'',100=>'',150=>'',200=>'',250=>''];
        $raPriorityOpts = ['-- Choose a Priority Variety --'=>0];
        list($raPrioritiesFromSheet,$nCvAdoptedFull,$nCvAdoptedPartial) = $this->adoption_priorities();
        foreach([50,100,150,200,250] as $nNeeded) {
            foreach($raPrioritiesFromSheet[$nNeeded] as $raP) {
                $raList[$nNeeded] .= "<div class='priority-variety' style='margin:5px'>
                                          <div class='priority-variety-name priority-variety-name-unopened' style='font-weight:bold'>{$raP['name']} </div>
                                          <div class='priority-variety-desc' style='padding-left:2em;display:none'>{$raP['desc']}</div>
                                      </div>";

                $raPriorityOpts[$raP['name']] = $raP['kPcv'];
            }
        }
        foreach( $raList as $nNeeded => $raP ) {
            if($raList[$nNeeded]) {
                if( $nNeeded==250 )
                    $sPriorityList .= "<div style=''>
                                         <div style='font-weight:bold'>Not yet adopted: up to \${$nNeeded} needed</div>
                                         <div style='margin-left:2em;margin-bottom:2em;padding-left:1em;border:1px solid #aaa;border-radius:5px'>{$raList[$nNeeded]}</div>
                                       </div>";
                else
                    $sPriorityList .= "<div style=''>
                                         <div style='font-weight:bold'>Partially adopted: up to \${$nNeeded} more needed</div>
                                         <div style='margin-left:2em;margin-bottom:2em;padding-left:1em;border:1px solid #aaa;border-radius:5px'>{$raList[$nNeeded]}</div>
                                       </div>";
            }
        }

        $fAmount = floatval($this->oStore->oForm->Value('slAdopt_amount'));
        $raAdopt = [250, 200, 150, 100, 50];
        $bAdoptX = !in_array($fAmount, $raAdopt);     // using the type-your-own-number box

        $s .= "<div class='container-fluid'><div class='row'>
               <div class='col-md-8'>
                   <p>Can you help Seeds of Diversity&rsquo;s Canadian Seed Library reach a major milestone in seed conservation?</p>
                   <div style='margin:2em 0 2em 5em'>
                       <p style='font-size: large; font-weight: bold;'>
                           {$nCvAdoptedFull} varieties fully adopted<br />
                           {$nCvAdoptedPartial} varieties partly adopted</p>
                       <p style='font-size: large; font-weight: bold; padding-left: 5em;'>Help us get to 1000 varieties!</p>
                   </div>
                   <p>Thanks to donations raised over the past two decades, we&rsquo;ve been able to securely and permanently
                      preserve hundreds of rare seed varieties in our Seed Library collection.
                      That&rsquo;s a lot, but it&rsquo;s really just a start because there are so many more. We&rsquo;re actively collecting
                      thousands more seed varieties, and we want to make sure they&rsquo;ll be secure too.
                   </p>
                   <br />

                   <p><strong>Our Plan for Permanent Seed Conservation</strong></p>
                   <p>Every variety that is &ldquo;adopted&rdquo; by donations is permanently preserved in our seed
                      collection, so generations of gardeners can keep growing and enjoying them. Adoption donations are permanent because they&rsquo;re kept in our
                      Seed Library Fund for the future, and that fund pays for the ongoing costs of our seed preservation work. <a
                          href='https://seeds.ca/diversity/seed-library/' target='_blank'>Find out more about our Seed Library collection</a></p>
                   <br />

                   <p><strong>You can donate any amount to adopt a variety</strong></p>
                   <p>A full adoption of $250 will preserve a seed variety for all time. You can also make a partial adoption of any amount. Donations of $50 or more
                      will be permanently recognized in the Seed Library, and the full amount of every adoption is a tax-receiptable charitable donation.</p>
                   <br />

                   <p><strong>Give a gift that lasts forever!</strong></p>
                   <p>Cards &amp; certificates are available for gift adoptions. Let us know how we can brighten another gardener's holidays!</p>
               </div>
               <div class='col-md-4'>
                   <img style='max-width:80%' src='https://seeds.ca/d?n=www/home/adopt-a-seed01-logo.png'/>
                   <div style='max-width:80%; background-color:#f8f8f8;border:1px solid #aaa;padding:1em 1em; margin-top:1em;text-align:center'>
                       <p>Seeds of Diversity's Canadian Seed Library is a collection of more than 3000 varieties of rare and endangered food plants,
                          backing up the work of our seed savers and Canadian heritage seed suppliers.</p>

                       <p><strong>This year, your donation can go twice as far! <br />A generous donor will match our next 100 adoption donations, building even greater
                          long-term support for our Seed Library collection.</strong></p>
                   </div>
               </div>
               </div>";

        $s .=
             "<div class='row' style='margin-top:1em'>
               <div class='col-md-8'>

               <table class='mbro_ctrl'>
               <tr><td colspan='2'><hr/></td></tr>
               <tr>
               <td style='vertical-align: top;padding-right:3em'>
                   <p style='font-weight:bold'>{$this->oStore->oL->S('Choose a variety to adopt')}</p>
                   <p style='padding-left:3em;white-space: nowrap;'>
                   {$this->oStore->oForm->Radio('slcvchoose','as_needed','',['checked'=>true])}&nbsp;&nbsp;{$this->oStore->oL->S('as needed')}<br/>
                   {$this->oStore->oForm->Radio('slcvchoose','priority','')}&nbsp;&nbsp;{$this->oStore->oForm->Select('slAdopt_kPcv', $raPriorityOpts)}<br/>
                   {$this->oStore->oForm->Radio('slcvchoose','','')}&nbsp;&nbsp;{$this->oStore->oForm->Text('slAdopt_cv',"",['size'=>15,'placeholder'=>"Tell us your favourite"])}
                   </p>
               </td>
               <td>
                   <p>Check our list of priority varieties below to see how you can help the most.</p>
                   <p>We're glad to work hard to preserve your favourite heritage variety too - just let us know how we can help.<br/>
                      <a href='https://seeds.ca/diversity/seed-library/list' target='_blank'>See our Seed Library collection here</a></p>
               </td>
               </tr>

               <tr><td colspan='2'><hr/></td></tr>

               <tr>
               <td style='vertical-align: top;padding-right:3em'>
                   <p style='font-weight:bold'>Amount of your adoption donation</p>
                   <p style='padding-left:3em;white-space: nowrap;'>
                   {$this->oStore->oForm->Radio('slAdopt_amount', 250, '')}&nbsp;&nbsp;{$this->oStore->oL->Dollar(250)}&nbsp;&nbsp;{$this->oStore->oL->S("Full adoption")}<br/>"
                   .SEEDCore_ArrayExpandSeries( $raAdopt,
                                                function($k,$d) { return($d<>250 ? "{$this->oStore->oForm->Radio('slAdopt_amount',$d,'')}&nbsp;&nbsp;{$this->oStore->oL->Dollar($d)}<br/>" : "" ); }
                                              )."
                   {$this->oStore->oForm->Radio('slAdopt_amount','','',['checked'=>$bAdoptX?'checked':false])}&nbsp;&nbsp;{$this->oStore->oForm->Text('slAdopt_amountX',"",['size'=>8,'value'=>($bAdoptX ? $this->oStore->myNumber($fAmount) : "")])}
                   </p>
               </td>
               <td>
                   <p>A full adoption of $250 preserves a variety forever in our Seed Library.</p>
                   <p>Partial adoptions are also very effective, because they add up together to save more heritage seed varieties.</p>
                   <p>Donations of $50 or more will be permanently recognized in the Seed Library.</p>
                   <p>The full amount of every adoption is a tax-receiptable charitable donation.
               </td>
               </tr>
"
/*
Adopt a Seed into Seeds of Diversity's Canadian Seed Library!
Seeds of Diversity's Canadian Seed Library is a collection of more than 3000 varieties of rare and endangered food plants, backing up the work of volunteer seed savers and Canadian heritage seed suppliers. We believe that even the rarest heritage seeds should be safe, and also available to everyone, so our Seed Library is more than a remote seed bank; it's a way to preserve and share the rich diversity and heritage of seeds that belong to all of us.

Thanks to donations raised over the past two decades, we’ve been able to permanently preserve and freely share hundreds of rare seed varieties in our Seed Library collection. Varieties like the rare Fundy tomato, the beautiful Peacework pepper, historic Old Ukrainian dill, and heirlooms from Canada and around the world like the delicious Souter’s watermelon.

That’s a lot, and we’re proud to be able to secure, preserve, and share so many precious, and delicious, heritage varieties. But it’s really just a start because there are so many more. We’re actively collecting thousands more seed varieties, and we want to make sure they’ll always be available for gardeners too.

Every variety that is “adopted” by donations is permanently preserved in our seed collection, so generations of gardeners can keep growing and enjoying them. Adoption donations are permanent because they’re kept in our Seed Library Fund for the future, and that fund pays for the ongoing costs of our seed preservation work.

You can find out more about our Seed Library, and our Adopt-a-Seed program at seeds.ca/adopt
 */

/*
               <tr><td colspan='2'><hr/></td></tr>

               <td style='vertical-align: top;padding-bottom:1em'>{$this->oStore->oL->S("Full adoption")}</td>
               <td style='padding-left:15px'>{$this->oStore->oForm->Radio("slAdopt_amount", 250, '')} {$this->oStore->oL->Dollar(250)}</td>
               </tr>"

               <tr>
               <td>{$this->oL->S("Partial adoption")}</td><td>";

        $s .= "<table border='0' cellspacing='0' cellpadding='10'><tr>";
        foreach( $raAdopt as $d ) {
            if( $d == 250 ) continue;
            $s .= "<td style='padding-left:15px;'>".$this->oForm->Radio("slAdopt_amount",$d,'').$this->oL->Dollar($d)."</td>";
        }
        $s .= "<td style='padding-left:15px'><input type='radio' name='".$this->oForm->Name('slAdopt_amount')."' value='X'".($bAdoptX ? " checked" : "")."/>"
             ."<INPUT type='text' size='8' name='".$this->oForm->Name('slAdopt_amountX')."' value='".($bAdoptX ? $this->myNumber($this->oForm->ValueEnt('slAdopt_amountX')) : "")."'/></td>"
             ."</tr></table>"
             ."</td></tr>


             ."<tr><td style='vertical-align: top'>{$this->oStore->oL->S("Partial adoption")}</td>
                   <td style='padding-left:15px'>"
                   .SEEDCore_ArrayExpandSeries( $raAdopt,
                                                function($k,$d) { return($d<>250 ? "{$this->oStore->oForm->Radio('slAdopt_amount',$d,'')}&nbsp;{$this->oStore->oL->Dollar($d)}<br/>" : "" ); }
                                              )
."
               <input type='radio' name='{$this->oStore->oForm->Name('slAdopt_amount')}' value=''".($bAdoptX ? " checked" : "")."/>&nbsp;
               <input type='text' size='8' name='{$this->oStore->oForm->Name('slAdopt_amountX')}' value='".($bAdoptX ? $this->oStore->myNumber($fAmount) : "")."'/>
               </td></tr>
*/
."
               <tr><td colspan='2'><hr/></td></tr>

               <tr>
               <td style='vertical-align: top;padding-right:3em'>
                   <p style='font-weight:bold'>Amount of your adoption donation</p>
                   <p style='padding-left:3em;white-space: nowrap;'>
                   {$this->oStore->oForm->Radio('slnamechoose',0,'',['checked'=>true])}&nbsp;&nbsp;{$this->oStore->oL->S('my name')}<br/>
                   {$this->oStore->oForm->Radio('slnamechoose',1,'')}&nbsp;&nbsp;{$this->oStore->oL->S('anonymous')}<br/>
                   {$this->oStore->oForm->Radio('slnamechoose',2,'')}&nbsp;&nbsp;{$this->oStore->oL->S('as a gift to')}&nbsp;&nbsp;{$this->oStore->oForm->Text('slAdopt_giftname',"",['size'=>25])}
                   </p>
               </td>
               <td>
                   <p>Donations of $50 or more will be permanently recognized in the Seed Library.</p>
                   <p>We'll send you an adoption certificate by email. Let us know if we can also send our thanks to a group, family, or other donors.</p>
                   <p>We're glad to send cards for gift adoptions too! Your forever-gift of a seed adoption in someone else's name is a receiptable donation to you, and a permanent recognition for them.</p>
               </td>
               </tr>
               </table>
             <p>&nbsp;</p>
             [[CONTINUE]]
             </div>

             <div class='col-md-4'>
                 <div style='border:1px solid #aaa;border-radius:5px;padding:1em'>
                 {$sPriorityList}
                 </div>
             </div>
             </div></div>";

             //."<div class='mbro_infobox'>Gift donors will be sent a card in the recipient's name, describing the adopted variety. Please make your donation by Dec 14 for holiday delivery.</div>"


        $s .= "<script>
               jQuery(document).ready(function($) {
                   // when a name is clicked, remove the caret and show the variety description
                   $('.priority-variety').on('click', function() {
                       jQuery(this).find('.priority-variety-name').removeClass('priority-variety-name-unopened');
                       jQuery(this).find('.priority-variety-desc').show();
                   });
               });
               </script>

               <!-- draw a downward caret after every name that is unopened -->
               <style>
               .priority-variety-name-unopened::after {
                   content: '';
                   display: inline-block;
                   margin-left: 6px;
                   vertical-align: middle;
                   border-left: 5px solid transparent;
                   border-right: 5px solid transparent;
                   border-top: 5px solid currentColor;
               }
               </style>
              ";

        return($s);
    }

    private function adoption_priorities()
    {
        $raPriorities = [50=>[],100=>[],150=>[],200=>[],250=>[]];   // keys are the amounts needed
        $nCvAdoptedFull = $nCvAdoptedPartial = 0;

        // get the list of kPcv in the priorities tab of the Adoptions Priorities spreadsheet
        $rQ = (new QServerSLAdoption($this->oStore->oApp))->Cmd('sladopt.readfromsheet', []);
        $raP = $rQ['bOk'] ? $rQ['raOut']['raPriority'] : [];
        $nCvAdoptedFull    = $rQ['bOk'] ? $rQ['raOut']['raStats']['nCvFull'] : [];
        $nCvAdoptedPartial = $rQ['bOk'] ? $rQ['raOut']['raStats']['nCvPartial'] : [];

        // Add to priorities list if there is no order that references it, and fAdoption is 0
// should exclude cancelled orders, and only apply to recent orders
        $oQRosetta = new QServerRosetta($this->oStore->oApp);
        foreach( $raP as $kPcv ) {
            $rQ = $oQRosetta->Cmd('rosetta-cultivarInfo', ['kPcv'=>$kPcv, 'mode'=>'all']);
            if(!$rQ['bOk']) continue;

            // kluge if a priority variety is already in an order during the past week, don't show it
            $dSince = date('Y-m-d', strtotime('-1 week'));
            if( $this->oStore->oApp->kfdb->Query1("SELECT count(*) FROM {$this->oStore->oApp->DBName('seeds1')}.mbr_order_pending
                                                   WHERE _status=0 AND sExtra LIKE '%slAdopt_kPcv={$kPcv}&%' AND _created>'$dSince'") ) {
                continue;
            }

            $raCV = ['kPcv'=>$kPcv, 'name'=>"{$rQ['raOut']['PxS']['P_name']} {$rQ['raOut']['PxS']['S_name_en']}", 'desc'=>$rQ['raOut']['PxS']['P_packetLabel']];

            if($rQ['raOut']['fAdoption'] > 200.0)  continue;
            else
            if($rQ['raOut']['fAdoption'] > 150.0)  $raPriorities[50][]  = $raCV;
            else
            if($rQ['raOut']['fAdoption'] > 100.0)  $raPriorities[100][] = $raCV;
            else
            if($rQ['raOut']['fAdoption'] >  50.0)  $raPriorities[150][] = $raCV;
            else
            if($rQ['raOut']['fAdoption'] >   0.0)  $raPriorities[200][] = $raCV;
            else
            if($rQ['raOut']['fAdoption'] ==  0.0)  $raPriorities[250][] = $raCV;
        }

        return([$raPriorities,$nCvAdoptedFull,$nCvAdoptedPartial]);
    }


/*
        $raP = [
             376,   // Amish Salad
             238,   // Burgess Stuffing
            3369,   // Dwarf Japanese
            3046,   // Federle
             743,   // Gallo Plum
            3400,   // German Yellow Cherry
            1034,   // Gregori
            3486,   // Hilda
            3256,   // Honey Drop
            2281,   // Jitomate Bulito
            1645,   // Manyel
             788,   // Milka's Red Bulgarian
            1600,   // Puck
            2271,   // Punta Banda
             347,   // Red Ruffles
            2357,   // Rumi Banjan
             263,   // Santa Cruz Kada
            1094,   // Summer pea
             375,   // Thai Pink Egg
            1806,   // Tumbling Tom
            1078,   // Norwegian Brown bean
              47,   // Sanguine Ameliore
            1817,   // Ganymede
            1277,   // Brun d'Hiver
            2468,   // Italienischer
            3394,   // Charlie's Red Staker
        ];
*/

}
