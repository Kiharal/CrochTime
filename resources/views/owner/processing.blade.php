<x-layout>
    <x-slot:nav>

    </x-slot:nav>
    <div id="loading-screen">
        This is processing
    </div>
    <script type="module">
        let id = {{ $timetable->id }}  
        
        window.Echo.channel(`api.timetable_set.${id}`)
        .listen('ShowTable', (event) => {
            window.location.assign(event.redirect_url;)
            console.log(event.message)
        })
        
    </script>
</x-layout>
