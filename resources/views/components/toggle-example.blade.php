{{-- Toggle Switch Example Page --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-8">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Toggle Switch Examples</h1>
    
    <div class="space-y-8">
        {{-- Basic Toggle --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Basic Toggle Switch</h2>
            <x-toggle-switch 
                name="basic_toggle" 
                label="Enable notifications" 
                :value="true"
            />
        </div>

        {{-- Different Sizes --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Different Sizes</h2>
            <div class="space-y-4">
                <x-toggle-switch name="small_toggle" label="Small" size="sm" />
                <x-toggle-switch name="medium_toggle" label="Medium (default)" size="md" />
                <x-toggle-switch name="large_toggle" label="Large" size="lg" />
            </div>
        </div>

        {{-- Different Colors --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Different Colors</h2>
            <div class="space-y-4">
                <x-toggle-switch name="green_toggle" label="Green (default)" color="green" :value="true" />
                <x-toggle-switch name="blue_toggle" label="Blue" color="blue" :value="true" />
                <x-toggle-switch name="red_toggle" label="Red" color="red" :value="true" />
                <x-toggle-switch name="purple_toggle" label="Purple" color="purple" :value="true" />
            </div>
        </div>

        {{-- Disabled State --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Disabled State</h2>
            <div class="space-y-4">
                <x-toggle-switch name="disabled_off" label="Disabled (off)" :disabled="true" />
                <x-toggle-switch name="disabled_on" label="Disabled (on)" :value="true" :disabled="true" />
            </div>
        </div>

        {{-- Without Label --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Without Label</h2>
            <div class="flex space-x-4">
                <x-toggle-switch name="no_label1" />
                <x-toggle-switch name="no_label2" :value="true" />
                <x-toggle-switch name="no_label3" size="lg" color="blue" />
            </div>
        </div>

        {{-- Form Example --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Form Example</h2>
            <form class="space-y-4">
                <x-toggle-switch 
                    name="email_notifications" 
                    label="Email Notifications" 
                    :value="true"
                />
                <x-toggle-switch 
                    name="sms_notifications" 
                    label="SMS Notifications" 
                    :value="false"
                />
                <x-toggle-switch 
                    name="push_notifications" 
                    label="Push Notifications" 
                    :value="true"
                />
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Save Settings
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

