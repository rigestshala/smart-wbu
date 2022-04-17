@servers(['local' => '127.0.0.1', 'hosting' => 'deployer@hosting.beder.edu.al -p 22000'])

@setup
    $ssh_server = 'deployer@hosting.beder.edu.al';
    $ssh_port = '22000';
    $repository = 'git@gitlab.com:elsidmiraka/microbis.git';
    $app_dir = '/srv/microbis.beder.edu.al';
    $release = date('YmdHis');
    $releases_dir = '/srv/microbis.beder.edu.al/releases';
    
    $new_release_dir = $releases_dir .'/'. $release;
@endsetup

@story('deploy')
    clone_repository
    run_composer
    update_symlinks
    compile_assets
    publish_assets
    start_maintenance_mode
    run_migrations
    end_maintenance_mode
    {{-- clear_cache --}}
@endstory

@task('clone_repository', ['on' => 'hosting'])
    echo 'Cloning repository'
    [ -d {{ $releases_dir }} ] || mkdir {{ $releases_dir }}
    git clone -b {{ $branch }} --depth 1 {{ $repository }} {{ $new_release_dir }}
    cd {{ $new_release_dir }}
    git reset --hard {{ $commit }}
@endtask

@task('run_composer', ['on' => 'hosting'])
    echo "Starting deployment ({{ $release }})"
    cd {{ $new_release_dir }}
    composer install --prefer-dist --no-scripts -q -o
@endtask

@task('update_symlinks', ['on' => 'hosting'])

    @if($branch == 'staging')
        {{-- keep different versions of the site running --}}
        chgrp -R www-data {{ $releases_dir }}/{{$release}}/storage
        chmod -R 775 {{ $releases_dir }}/{{$release}}/storage
    @else
        echo "Linking storage directory"
        rm -rf {{ $new_release_dir }}/storage
        rm -rf {{ $new_release_dir }}/bootstrap/cache
    @endif

    @if($branch == 'production')
        ln -nfs {{ $app_dir }}/shared/storage {{ $new_release_dir }}/storage
        ln -nfs {{ $app_dir }}/shared/cache {{ $new_release_dir }}/bootstrap/cache
    @endif

    @if($branch == 'staging')
        echo 'Copying .env file'
        cp -f {{ $app_dir }}/.env_staging {{ $new_release_dir }}/.env
        sed -ie 's/beta.bos/{{$release}}.beta.bos/' {{ $new_release_dir }}/.env
    @elseif($branch == 'production')
        echo 'Linking .env file'
        ln -nfs {{ $app_dir }}/.env {{ $new_release_dir }}/.env
    @endif

    echo 'Linking current release'
    @if($branch == 'staging')
        ln -nfs {{ $new_release_dir }} {{ $app_dir }}/staging
    @elseif($branch == 'production')
        ln -nfs {{ $new_release_dir }} {{ $app_dir }}/live
    @endif
@endtask

@task('run_migrations', ['on' => 'hosting'])
    php {{ $new_release_dir }}/artisan migrate --force
@endtask

@task('start_maintenance_mode', ['on' => 'hosting'])
    php {{ $new_release_dir }}/artisan down
@endtask

@task('end_maintenance_mode', ['on' => 'hosting'])
    php {{ $new_release_dir }}/artisan up
@endtask

@task('compile_assets', ['on' => 'local'])
    npm install
    npm run production
@endtask

@task('publish_assets', ['on' => 'local'])
    scp -P {{ $ssh_port }} -rq public/css/ {{ $ssh_server }}:{{$new_release_dir}}/public
    scp -P {{ $ssh_port }} -rq public/js/ {{ $ssh_server }}:{{ $new_release_dir }}/public
    scp -P {{ $ssh_port }} -rq public/fonts/ {{ $ssh_server }}:{{ $new_release_dir }}/public
    scp -P {{ $ssh_port }} -q public/mix-manifest.json {{ $ssh_server }}:{{ $new_release_dir }}/public
@endtask

@task('clear_cache', ['on' => 'vps'])
    php {{ $app_dir }}/cachetool.phar opcache:reset --fcgi=/var/run/php/php7.3-fpm.sock
@endtask
