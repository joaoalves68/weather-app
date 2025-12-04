<div>
    <flux:card class="space-y-6">
        <div>
            <flux:heading size="xl">Registros Meteorológicos</flux:heading>
            <flux:subheading>
                Histórico de dados climáticos das cidades monitoradas
            </flux:subheading>
        </div>

        <div>
            {{ $this->table }}
        </div>
    </flux:card>
</div>