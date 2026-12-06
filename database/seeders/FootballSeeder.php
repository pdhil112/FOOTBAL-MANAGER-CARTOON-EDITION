<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class FootballSeeder extends Seeder {
 public function run(): void {
  $data=json_decode(file_get_contents(database_path('seeders/leagues.json')),true,flags:JSON_THROW_ON_ERROR);
  $positions=['GK','GK','CB','CB','LB','RB','DM','CM','CM','AM','LW','RW','ST','ST'];
  foreach($data as $league){
   DB::table('leagues')->updateOrInsert(['id'=>$league['id']],['name'=>$league['name'],'country'=>$league['country'],'conf'=>$league['conf'],'strength'=>$league['strength'],'level'=>$league['level']??1,'parent_id'=>$league['parent']??null,'created_at'=>now(),'updated_at'=>now()]);
   foreach($league['clubs'] as $name){
    $id=$league['id'].'-'.Str::slug($name);$hash=crc32($name);$strength=max(40,min(95,$league['strength']+(($hash%9)-4)));
    DB::table('clubs')->updateOrInsert(['id'=>$id],['league_id'=>$league['id'],'name'=>$name,'short'=>strtoupper(Str::substr(Str::replace('-','',Str::slug($name)),0,3)),'strength'=>$strength,'primary_color'=>sprintf('#%06X',($hash&0x7FFFFF)|0x202020),'created_at'=>now(),'updated_at'=>now()]);
    if(DB::table('players')->where('club_id',$id)->exists()){$academyCount=DB::table('players')->where('club_id',$id)->where('name','like','Akademi %')->count();if($academyCount<20){$academyRows=[];for($i=$academyCount;$i<20;$i++){$ovr=max(40,min(72,$strength-24+(($hash>>($i%16))%19)));$academyRows[]=$this->player($id,'Akademi '.$name.' '.str_pad((string)($i+1),2,'0',STR_PAD_LEFT),$positions[$i%count($positions)],15+$i%4,$ovr,min(99,$ovr+18+$i%7),true,$i+20);}DB::table('players')->insert($academyRows);}continue;}
    $rows=[];
    foreach($positions as $i=>$pos){$ovr=max(42,min(92,$strength-12+(($hash>>($i%16))%25)));$rows[]=$this->player($id,'Squad '.$name.' '.str_pad((string)($i+1),2,'0',STR_PAD_LEFT),$pos,18+$i%13,$ovr,min(96,$ovr+8),false,$i);}
    for($i=0;$i<20;$i++){$ovr=max(40,min(72,$strength-24+(($hash>>($i%16))%19)));$rows[]=$this->player($id,'Akademi '.$name.' '.str_pad((string)($i+1),2,'0',STR_PAD_LEFT),$positions[$i%count($positions)],15+$i%4,$ovr,min(99,$ovr+18+$i%7),true,$i+20);}
    DB::table('players')->insert($rows);
   }
  }
 }
 private function player(string $club,string $name,string $pos,int $age,int $ovr,int $pot,bool $academy,int $n):array{return ['club_id'=>$club,'name'=>$name,'position'=>$pos,'age'=>$age,'overall'=>$ovr,'potential'=>$pot,'is_academy'=>$academy,'technical'=>$ovr,'fitness'=>min(99,$ovr+$n%6),'tactics'=>max(35,$ovr-3),'finishing'=>$pos==='ST'?min(99,$ovr+5):max(35,$ovr-5),'goalkeeping'=>$pos==='GK'?min(99,$ovr+6):20,'morale'=>70,'created_at'=>now(),'updated_at'=>now()];}
}
