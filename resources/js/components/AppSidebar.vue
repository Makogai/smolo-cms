<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Banknote, Building2, FileText, Gavel, LayoutGrid, ScrollText, Users } from 'lucide-vue-next';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    { title: 'Dashboard', href: '/dashboard', icon: LayoutGrid },
    { title: 'Korisnici', href: '/korisnici', icon: Users },
    { title: 'Predmeti', href: '/predmeti', icon: FileText },
    { title: 'Rješenja', href: '/rjesenja', icon: Gavel },
    { title: 'Isplate', href: '/isplate', icon: Banknote },
    { title: 'Odluke naknade', href: '/odluke-naknade', icon: Building2 },
    { title: 'Audit log', href: '/audit-log', icon: ScrollText },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link href="/dashboard">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
