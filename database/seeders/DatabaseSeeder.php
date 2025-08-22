<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Team, Player, MatchVolly, SetScore, MatchStat};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $gandaki = Team::create(['name'=>'Gandaki Thunders','short_name'=>'Gandaki']);
        $lalitpur = Team::create(['name'=>'Lalitpur Queens','short_name'=>'Lalitpur']);

        foreach (range(1,12) as $i) {
            Player::create(['team_id'=>$gandaki->id,'name'=>'Player '.$i,'jersey_no'=>$i,'is_captain'=>$i===3]);
            Player::create(['team_id'=>$lalitpur->id,'name'=>'Player '.$i,'jersey_no'=>$i,'is_captain'=>$i===4]);
        }

        $match = MatchVolly::create([
            'team1_id'=>$gandaki->id,'team2_id'=>$lalitpur->id,'status'=>'ongoing','current_set'=>4
        ]);

        $sets = [
            [1,20,15],[2,15,20],[3,15,20],[4,20,15],[5,0,0],
        ];
        foreach ($sets as [$no,$s1,$s2]) {
            SetScore::create(['matchvolly_id'=>$match->id,'set_no'=>$no,'team1_score'=>$s1,'team2_score'=>$s2]);
        }

        MatchStat::create(['matchvolly_id'=>$match->id,'team_id'=>$gandaki->id,'kills'=>33,'digs'=>10,'aces'=>17,'assists'=>10,'blocks'=>17,'service'=>100]);
        MatchStat::create(['matchvolly_id'=>$match->id,'team_id'=>$lalitpur->id,'kills'=>33,'digs'=>10,'aces'=>17,'assists'=>10,'blocks'=>17,'service'=>100]);
    }
}
