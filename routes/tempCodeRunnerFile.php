<?php
dump(DB::select('select * from users where id = ? and sleep(1)',[1]));
     dump(DB::select('select * from users where id = :id',['id'=>1])); //named binding
     dump(DB::select('select count(id) as users_number from users'));
     dump(DB::scalar('select count(1) from users')); // single value